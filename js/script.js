document.getElementById('signup-form').addEventListener('submit', function(e){
    let email = document.querySelector('input[name="email"]').value;
    if(!email.includes('@')){
        alert("Please enter a valid email!");
        e.preventDefault();
    }
});
