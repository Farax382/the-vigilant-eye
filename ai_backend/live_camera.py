import cv2
import os
import time
import numpy as np
from flask import Flask, Response, request, jsonify, send_from_directory
from flask_cors import CORS
from deepface import DeepFace

app = Flask(__name__)
CORS(app)

DB_PATH = "../public/storage/persons"
DETECTION_PATH = "./detections"
latest_detections = []

if not os.path.exists(DETECTION_PATH):
    os.makedirs(DETECTION_PATH)

# -----------------------------
# STREAM + DETECTION
# -----------------------------
def generate_frames(stream_url):

    print("STREAM:", stream_url)

    cap = cv2.VideoCapture(stream_url)

    if not cap.isOpened():
        print("❌ Camera not opened")
        return

    last_alert_time = 0

    while True:
        success, frame = cap.read()

        if not success or frame is None:
            continue

        frame = cv2.resize(frame, (640, 480))

        try:
            results = DeepFace.find(
                img_path=frame,
                db_path=DB_PATH,
                model_name="VGG-Face",
                enforce_detection=False,
                silent=True
            )

            if len(results) > 0 and not results[0].empty:

                match = results[0].iloc[0]
                person_name = os.path.splitext(os.path.basename(match['identity']))[0]

                x = int(match['source_x'])
                y = int(match['source_y'])
                w = int(match['source_w'])
                h = int(match['source_h'])

                cv2.rectangle(frame, (x, y), (x+w, y+h), (0,255,0), 2)
                cv2.putText(frame, person_name, (x, y-10),
                            cv2.FONT_HERSHEY_SIMPLEX, 0.7, (0,255,0), 2)

                if time.time() - last_alert_time > 5:

                    filename = f"{person_name}_{int(time.time())}.jpg"
                    filepath = os.path.join(DETECTION_PATH, filename)

                    cv2.imwrite(filepath, frame)

                    latest_detections.append({
                        "person": person_name,
                        "time": time.strftime("%H:%M:%S"),
                        "image": filename
                    })

                    if len(latest_detections) > 10:
                        latest_detections.pop(0)

                    last_alert_time = time.time()

            else:
                gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
                face_cascade = cv2.CascadeClassifier(
                    cv2.data.haarcascades + 'haarcascade_frontalface_default.xml'
                )
                faces = face_cascade.detectMultiScale(gray, 1.1, 4)

                for (x,y,w,h) in faces:
                    cv2.rectangle(frame, (x,y), (x+w,y+h), (0,0,255), 2)
                    cv2.putText(frame, "Unknown", (x,y-10),
                                cv2.FONT_HERSHEY_SIMPLEX, 0.6, (0,0,255), 2)

        except Exception as e:
            print("AI ERROR:", e)

        ret, buffer = cv2.imencode('.jpg', frame)

        yield (b'--frame\r\n'
               b'Content-Type: image/jpeg\r\n\r\n' + buffer.tobytes() + b'\r\n')


# -----------------------------
# ROUTES
# -----------------------------
@app.route('/live')
def live():
    url = request.args.get("url")
    return Response(generate_frames(url),
                    mimetype='multipart/x-mixed-replace; boundary=frame')


@app.route('/alert')
def alert():
    if latest_detections:
        return jsonify(latest_detections[-1])
    return jsonify(None)


@app.route('/detections/<filename>')
def detections(filename):
    return send_from_directory(DETECTION_PATH, filename)


# -----------------------------
# RUN
# -----------------------------
if __name__ == "__main__":
    print("🚀 AI Backend Running...")

    DeepFace.build_model("VGG-Face")

    app.run(host="0.0.0.0", port=5000)