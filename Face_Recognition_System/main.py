
import cv2
import os
import numpy as np

# ==================================
# FACE RECOGNITION SYSTEM
# ==================================

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

KNOWN_FACES = os.path.join(BASE_DIR, "known_faces")
TEST_IMAGE = os.path.join(BASE_DIR, "test_images", "test.jpg")
RESULT_IMAGE = os.path.join(BASE_DIR, "recognition_result.jpg")

# Lower score means a better match.
# This is a starting threshold; tune it using test photos.
CONFIDENCE_LIMIT = 60

# Face detector
face_detector = cv2.CascadeClassifier(
    cv2.data.haarcascades +
    "haarcascade_frontalface_default.xml"
)

if face_detector.empty():
    raise RuntimeError("Face detector could not be loaded!")

# LBPH recognizer
recognizer = cv2.face.LBPHFaceRecognizer_create()

labels = {}
training_faces = []
training_ids = []

current_id = 0

# ==================================
# STEP 1: LOAD TRAINING IMAGES
# ==================================

print("\nLoading training images...\n")

for person_name in sorted(os.listdir(KNOWN_FACES)):

    person_folder = os.path.join(KNOWN_FACES, person_name)

    if not os.path.isdir(person_folder):
        continue

    person_count = 0

    for image_name in sorted(os.listdir(person_folder)):

        if not image_name.lower().endswith(
            (".jpg", ".jpeg", ".png")
        ):
            continue

        image_path = os.path.join(person_folder, image_name)
        image = cv2.imread(image_path)

        if image is None:
            print("Cannot read:", image_name)
            continue

        gray = cv2.cvtColor(image, cv2.COLOR_BGR2GRAY)

        detected_faces = face_detector.detectMultiScale(
            gray,
            scaleFactor=1.1,
            minNeighbors=5,
            minSize=(60, 60)
        )

        if len(detected_faces) == 0:
            print("No face found in:", image_name)
            continue

        # Use the largest detected face
        x, y, w, h = max(
            detected_faces,
            key=lambda box: box[2] * box[3]
        )

        face = gray[y:y+h, x:x+w]
        face = cv2.equalizeHist(face)
        face = cv2.resize(face, (200, 200))

        training_faces.append(face)
        training_ids.append(current_id)

        person_count += 1

    if person_count > 0:
        labels[current_id] = person_name
        print(person_name, ":", person_count, "faces")
        current_id += 1
    else:
        print("WARNING: No usable faces for", person_name)

# ==================================
# STEP 2: TRAIN MODEL
# ==================================

if len(training_faces) == 0:
    print("\nERROR: No training faces found!")
    raise SystemExit

recognizer.train(
    training_faces,
    np.array(training_ids, dtype=np.int32)
)

print("\nTraining completed!")
print("Total training faces:", len(training_faces))

# ==================================
# STEP 3: LOAD TEST IMAGE
# ==================================

test_image = cv2.imread(TEST_IMAGE)

if test_image is None:
    print("\nERROR: test.jpg not found!")
    raise SystemExit

gray_test = cv2.cvtColor(
    test_image, cv2.COLOR_BGR2GRAY
)

detected = face_detector.detectMultiScale(
    gray_test,
    scaleFactor=1.1,
    minNeighbors=5,
    minSize=(60, 60)
)

print("\nTotal Faces Detected:", len(detected))

if len(detected) == 0:
    print("No face detected in test image.")

# ==================================
# STEP 4: FACE RECOGNITION
# ==================================

for (x, y, w, h) in detected:

    face = gray_test[y:y+h, x:x+w]
    face = cv2.equalizeHist(face)
    face = cv2.resize(face, (200, 200))

    predicted_id, confidence = recognizer.predict(face)

    if confidence <= CONFIDENCE_LIMIT and predicted_id in labels:

        name = labels[predicted_id]
        color = (0, 255, 0)

        print(
            "Recognized:", name,
            "| Distance:", round(confidence, 2)
        )

    else:

        name = "Unknown"
        color = (0, 0, 255)

        print(
            "Unknown Face",
            "| Distance:", round(confidence, 2)
        )

    # Draw rectangle
    cv2.rectangle(
        test_image,
        (x, y),
        (x+w, y+h),
        color,
        2
    )

    # Display name
    cv2.putText(
        test_image,
        name,
        (x, max(y-10, 25)),
        cv2.FONT_HERSHEY_SIMPLEX,
        0.8,
        color,
        2
    )

# ==================================
# STEP 5: SAVE RESULT
# ==================================

cv2.imwrite(RESULT_IMAGE, test_image)

print("\nResult saved as recognition_result.jpg")

# Display result
cv2.imshow(
    "AI Face Recognition System",
    test_image
)

cv2.waitKey(0)
cv2.destroyAllWindows()
