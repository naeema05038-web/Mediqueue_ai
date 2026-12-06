<?php
require_once 'includes/init.php';
require_role('patient');
include 'includes/header.php';
?>

<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-primary">
            <div class="card-body p-4">
                <h3 class="text-center mb-4 text-primary">🩺 Smart Triage Assistant</h3>
                
                <div id="step1">
                    <h5 class="fw-bold mb-3">Step 1: Describe your symptoms</h5>
                    <div class="mb-3">
                        <label class="form-label">What are you feeling?</label>
                        <textarea id="symptoms" class="form-control" rows="3" placeholder="e.g., Chest pain since this morning, feeling dizzy"></textarea>
                    </div>
                    <button type="button" id="continueBtn" class="btn btn-primary w-100" onclick="generateQuestions()">Continue</button>
                </div>

                <div id="step2" class="d-none">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Step 2: A few quick questions</h5>
                        <span class="badge bg-info text-dark">Made for you by the AI</span>
                    </div>
                    <form id="aiForm" method="POST" action="process_token.php">
                        <input type="hidden" id="originalSymptoms" name="symptoms">
                        <input type="hidden" id="aiUrgency" name="urgency">
                        <input type="hidden" id="aiService" name="service">
                        
                        <div id="dynamicQuestions" class="mb-4"></div>
                        
                        <div class="alert alert-secondary small">
                            The AI helps decide who is seen first. It is not a diagnosis, and staff always make the final call.
                        </div>
                        <button type="submit" class="btn btn-success w-100 fw-bold py-2">Get my token</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
async function generateQuestions() {
    const symptoms = document.getElementById('symptoms').value.trim();
    if (!symptoms) {
        alert("Please describe your symptoms first.");
        return;
    }

    const btn = document.getElementById('continueBtn');
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> AI is thinking...';
    btn.disabled = true;

    try {
        let res = await fetch('../api/generate_form.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `symptoms=${encodeURIComponent(symptoms)}`
        });
        
        let data = await res.json();

        // 🚨 এখানে কনসোলে আউটপুট দেখার জন্য লগ দেওয়া হলো
        console.log("AI Response:", data);

        if (data.status === 'success') {
            document.getElementById('step1').classList.add('d-none');
            document.getElementById('step2').classList.remove('d-none');
            
            // হিডেন ফিল্ডে AI-এর ডাটা সেট করা
            document.getElementById('originalSymptoms').value = symptoms;
            document.getElementById('aiUrgency').value = data.urgency;
            document.getElementById('aiService').value = data.service;

            const container = document.getElementById('dynamicQuestions');
            container.innerHTML = '';
            
            data.questions.forEach((q, index) => {
                container.innerHTML += `
                    <div class="mb-3">
                        <label class="form-label fw-bold">${index + 1}. ${q}</label>
                        <input type="text" name="answers[${index}]" class="form-control" required placeholder="Your answer...">
                    </div>
                `;
            });
        } else {
            alert("Error: " + data.message);
            btn.innerHTML = 'Continue';
            btn.disabled = false;
        }
    } catch (e) {
        console.error("Fetch Error:", e);
        alert("Network error. Please try again.");
        btn.innerHTML = 'Continue';
        btn.disabled = false;
    }
}
</script>

<?php include 'includes/footer.php'; ?>