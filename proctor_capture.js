/**
 * Automated Student Exam Proctoring & Info Capture
 */
class ExamProctor {
    constructor(studentId, examId, apiEndpoint) {
        this.studentId = studentId;
        this.examId = examId;
        this.apiEndpoint = apiEndpoint;
        this.videoElement = document.createElement('video');
        this.canvasElement = document.createElement('canvas');
        this.isCapturing = false;
    }

    // Initialize webcam feed with fallback constraints
    async startCamera(containerId) {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ 
                video: true, 
                audio: false 
            });

            this.videoElement.srcObject = stream;
            this.videoElement.setAttribute('playsinline', 'true');
            this.videoElement.setAttribute('autoplay', 'true');
            this.videoElement.muted = true;

            const container = document.getElementById(containerId);
            if (container) {
                container.innerHTML = ''; // Clear previous contents
                container.appendChild(this.videoElement);
            }

            await this.videoElement.play();
            this.isCapturing = true;
            console.log("Webcam stream started successfully.");
        } catch (err) {
            console.error("Camera access error:", err);
            alert("Camera access is required for this exam.");
        }
    }

    // Capture snapshot frame and send to backend API
    captureSnapshot() {
        if (!this.isCapturing) return;

        const width = this.videoElement.videoWidth || 640;
        const height = this.videoElement.videoHeight || 480;

        this.canvasElement.width = width;
        this.canvasElement.height = height;

        const context = this.canvasElement.getContext('2d');
        context.drawImage(this.videoElement, 0, 0, width, height);

        const imageBase64 = this.canvasElement.toDataURL('image/jpeg', 0.85);
        this.uploadFrame(imageBase64);
    }

    // Upload payload to PHP endpoint
    async uploadFrame(imageData) {
        const payload = {
            student_id: this.studentId,
            exam_id: this.examId,
            image_data: imageData
        };

        try {
            const response = await fetch(this.apiEndpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const result = await response.json();
            console.log("Proctoring Server Response:", result);
        } catch (error) {
            console.error("Failed to upload capture log:", error);
        }
    }

    // Trigger auto-capture interval
    startAutoCapture(intervalMs = 5000) {
        setInterval(() => {
            this.captureSnapshot();
        }, intervalMs);
    }
}