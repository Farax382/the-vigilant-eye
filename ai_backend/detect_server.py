from flask import Flask, request, jsonify, send_from_directory
import cv2
import numpy as np
import tempfile
import os
from deepface import DeepFace
from scipy.spatial.distance import cosine

app = Flask(__name__)

print("AI Server Started")

OUTPUT_FOLDER = "detections"

if not os.path.exists(OUTPUT_FOLDER):
    os.makedirs(OUTPUT_FOLDER)


@app.route('/detect', methods=['POST'])
def detect():
    try:
        video_file = request.files.get('video')
        target_images = request.files.getlist('target_image[]')

        if video_file is None:
            return jsonify({"error": "No video received"})

        if len(target_images) == 0:
            return jsonify({
                "timestamps": [],
                "detections": [],
                "error": "No target images selected"
            })

        # -----------------------------
        # SAVE VIDEO
        # -----------------------------
        temp_video = tempfile.NamedTemporaryFile(delete=False, suffix=".mp4")
        video_file.save(temp_video.name)

        # -----------------------------
        # CREATE TARGET EMBEDDINGS
        # -----------------------------
        target_embeddings = []

        for img in target_images:
            temp_target = tempfile.NamedTemporaryFile(delete=False, suffix=".jpg")
            img.save(temp_target.name)

            emb = DeepFace.represent(
                img_path=temp_target.name,
                model_name="Facenet512",
                enforce_detection=False
            )[0]["embedding"]

            target_embeddings.append(np.array(emb))

        print("Target embeddings loaded:", len(target_embeddings))

        # -----------------------------
        # OPEN VIDEO
        # -----------------------------
        cap = cv2.VideoCapture(temp_video.name)

        fps = cap.get(cv2.CAP_PROP_FPS)
        if fps == 0:
            fps = 25

        frame_number = 0
        timestamps = []
        detections = []

        face_detector = cv2.CascadeClassifier(
            cv2.data.haarcascades + "haarcascade_frontalface_default.xml"
        )

        last_detection_time = -5

        # -----------------------------
        # PROCESS VIDEO
        # -----------------------------
        while cap.isOpened():
            ret, frame = cap.read()

            if not ret:
                break

            frame_number += 1

            # Process 1 frame per second
            if frame_number % int(fps) != 0:
                continue

            frame_small = cv2.resize(frame, None, fx=0.7, fy=0.7)
            rgb = cv2.cvtColor(frame_small, cv2.COLOR_BGR2RGB)

            faces = face_detector.detectMultiScale(rgb, 1.2, 4)
            print("Faces detected:", len(faces))

            for (x, y, w, h) in faces:
                face_crop = rgb[y:y + h, x:x + w]

                face_crop = cv2.resize(face_crop, (160, 160))
                face_crop = cv2.cvtColor(face_crop, cv2.COLOR_RGB2BGR)

                try:
                    emb = DeepFace.represent(
                        face_crop,
                        model_name="Facenet512",
                        enforce_detection=False
                    )[0]["embedding"]

                    emb = np.array(emb)

                    for ref_embedding in target_embeddings:
                        similarity = 1 - cosine(ref_embedding, emb)
                        print("Similarity value:", similarity)

                        if similarity > 0.40:
                            second = frame_number / fps

                            if second - last_detection_time < 3:
                                continue

                            last_detection_time = second
                            timestamps.append(round(second, 2))

                            # Draw bounding box
                            cv2.rectangle(
                                frame_small,
                                (x, y),
                                (x + w, y + h),
                                (0, 255, 0),
                                3
                            )

                            filename = f"detected_{frame_number}.jpg"
                            filepath = os.path.join(OUTPUT_FOLDER, filename)

                            cv2.imwrite(filepath, frame_small)

                            detections.append({
                                "time": round(second, 2),
                                "image": filename,
                                "x": int(x + w / 2),
                                "y": int(y + h / 2)
                            })

                            print("MATCH FOUND at", second)
                            break

                except Exception as e:
                    print("Embedding error:", e)

        cap.release()

        try:
            os.remove(temp_video.name)
        except:
            pass

        return jsonify({
            "timestamps": timestamps,
            "detections": detections
        })

    except Exception as e:
        return jsonify({
            "timestamps": [],
            "detections": [],
            "error": str(e)
        })


@app.route('/detections/<filename>')
def serve_image(filename):
    return send_from_directory(OUTPUT_FOLDER, filename)


if __name__ == "__main__":
    app.run(port=5000)