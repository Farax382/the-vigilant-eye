import cv2

cap = cv2.VideoCapture("http://192.168.43.125:4747/video")

while True:
    ret, frame = cap.read()

    if not ret:
        print("❌ Camera failed")
        break

    print("✅ Frame received")

    cv2.imshow("Test", frame)

    if cv2.waitKey(1) == 27:
        break