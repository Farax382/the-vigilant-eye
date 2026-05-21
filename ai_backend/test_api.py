import requests

print("Sending video to AI server...")

url = "http://127.0.0.1:5000/detect"

files = {
    "video": open("test.mp4", "rb")
}

response = requests.post(url, files=files)

print("Status Code:", response.status_code)
print("Response:", response.text)