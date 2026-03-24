function togglePassword(id) {
    var x = document.getElementById(id);
    x.type = (x.type === "password") ? "text" : "password";
}
function togglePassword(id){
    let input = document.getElementById(id);

    if(input.type === "password"){
        input.type = "text";
    } else {
        input.type = "password";
    }
}