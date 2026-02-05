document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Auto-Dismiss Flash Messages
    const flashMsg = document.getElementById('msg-flash');
    if(flashMsg) {
        setTimeout(() => {
            flashMsg.style.opacity = '0';
            setTimeout(() => flashMsg.remove(), 1000);
        }, 3000);
    }

    // 2. E-Prescribing Safety Check (Source: 13)
    // Intercepts the form submission to ask for confirmation
    const prescriptionForm = document.querySelector('form[action*="prescriptions/create"]');
    
    if (prescriptionForm) {
        prescriptionForm.addEventListener('submit', (e) => {
            const medName = document.querySelector('input[name="medication_name"]').value;
            const dosage = document.querySelector('input[name="dosage"]').value;
            
            // Confirm details with the user
            const confirmMsg = `CONFIRM PRESCRIPTION:\n\nMedication: ${medName}\nDosage: ${dosage}\n\nClick OK to transmit to pharmacy.`;
            
            if (!confirm(confirmMsg)) {
                e.preventDefault(); // Stop submission if canceled
            }
        });
    }
});