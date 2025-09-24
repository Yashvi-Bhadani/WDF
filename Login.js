const Email=document.querySelector('#mail');
const password=document.querySelector('#password');
const form=document.querySelector('#form');

form.addEventListener('submit',(e)=>{
  
 e.preventDefault();
    fetchJsonData();
})


// function fetchJsonData(){
//     email=Email.value;
//     pass=password.value;
//     let userData={
//         Email:email,
//         Password:pass
//     }
//     let div= document.createElement('div');
      
//    div.id='jsonOutput';
//    form.appendChild(div)
// //    form.parentNode.appendChild(div);
//    div.innerHTML="<pre>"+JSON.stringify(userData,null,2)+"</pre>"
 
// }