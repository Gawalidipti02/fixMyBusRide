from ultralytics import YOLO
import sys
import json
import os
import contextlib

# Disable YOLO verbosity as much as possible
os.environ["YOLO_VERBOSE"] = "False"

model = YOLO("yolov8n.pt")

image_path = sys.argv[1]

# Silence YOLO stdout/stderr
with open(os.devnull, "w") as devnull:
    with contextlib.redirect_stdout(devnull):
        with contextlib.redirect_stderr(devnull):
            results = model(image_path, conf=0.15)

labels = []
for r in results:
    for c in r.boxes.cls:
        labels.append(model.names[int(c)])

labels = list(set(labels))

priority = "Low"
if "fire" in labels or "smoke" in labels:
    priority = "High"
elif "person" in labels:
    priority = "Medium"

# 🔥 VERY IMPORTANT: JSON MARKERS
print("###JSON_START###")
print(json.dumps({
    "objects": labels,
    "priority": priority
}))
print("###JSON_END###")
