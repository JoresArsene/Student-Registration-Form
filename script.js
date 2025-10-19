function validateForm() {
    const fields = document.querySelector("input");
    for(let field of fields) {
        if (field.value.trim() === "") {
            alert("Please fill out all fields!");
            field.focus();
            return false;
        }
    }
    return true;
} 

// Prevent numbers in the firstname field
const firstnameField = document.getElementById('firstname');
firstnameField.addEventListener('input', function() {
    // Accept letters and spaces only
    this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
});

// Do Same for all other name fields
const lastnameField = document.getElementById('lastname');
lastnameField.addEventListener('input', function() {
    // Same as above
    this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
});