const Name=document.querySelector('#Name');
const Email=document.querySelector('#mail');
const password=document.querySelector('#password');
const password2=document.querySelector('#password2');
const mobileNo=document.querySelector('#MobileNo');
let isEqual=document.querySelector('.isEqual');
const form=document.querySelector('form');

 const passStrength=(pass)=>{
   const length=pass.length;
    console.log(length)
        
    let strength =document.querySelector('.strength');
      if(length> 0 && length<4){
       
        strength.innerText="Weak Password";
      }
      else if(length >=4 && length<7){
        strength.innerText="Moderate Password";
      }
     else if(length>=7 ){
        strength.innerText="Strong Password";
      }
      return length>0;
}


 let validPass= ()=>{
    if(password.value!==password2.value){
       isEqual.innerText="Passwords are not Equal";
       return false;
    }
    else{
         isEqual.innerText="";
         return true;
    }
}
let checkPass=()=>{
    if(password.value!==password2.value){
        alert("Passwords are not equal");
        return false;
    }
    return true;
}
const validMobileNo=()=>{
    const m1=mobileNo.value.trim();
    const mobileNoPattern=/^[0-9]{10}$/;
    if(!mobileNoPattern.test(m1)){
        alert("Please enter a valid 10-digit mobile number.");
        return false;
    }
    return true;
}

password.addEventListener('input',()=>{
    passStrength(password.value);
    validPass();
});
 password2.addEventListener('input', validPass);


 form.addEventListener('submit', async (e) => {
    let valid = true;
    if (!checkPass()) valid = false;
    if (!validMobileNo()) valid = false;
    if (!valid) {
        e.preventDefault();
        return;
    }

    // Prevent default to show JSON and redirect manually
    e.preventDefault();

    // Show JSON (display in a dedicated div, not inside the form)
    await fetchJsonData();

    // Redirect after a short delay
    setTimeout(() => {
        window.location.href = "Login.html";
    },50000);
});

// Update fetchJsonData to display JSON in a visible div
function fetchJsonData() {
    return new Promise((resolve, reject) => {
        setTimeout(() => {
            const NameInput = Name.value;
            const EmailInput = Email.value;
            const mobileNoInput = mobileNo.value;
            let userData = {
                Name: NameInput,
                Email: EmailInput,
                Mobile_Number: mobileNoInput
            };
            // Display JSON in a dedicated div

              let  div = document.createElement('div');
                div.id = 'jsonOutput';
                div.style.background = '#f4f4f4';
                div.style.padding = '10px';
                div.style.marginTop = '10px';
                form.parentNode.appendChild(div);
            
            div.innerHTML = "<pre>" + JSON.stringify(userData, NULL, 2) + "</pre>";
            resolve("success");
        }, 100);
    });
}


