function validateForm() {

    let name = document.getElementById("studentName").value;
    let math = document.getElementById("math").value;
    let english = document.getElementById("english").value;
    let science = document.getElementById("science").value;
    let programming = document.getElementById("programming").value;

    if (name === "") {
        alert("Please enter the student's name.");
        return false;
    }

    if (math === "" || english === "" || science === "" || programming === "") {
        alert("Please enter all grades.");
        return false;
    }

    return true;
}