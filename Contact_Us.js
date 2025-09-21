
const Name = document.querySelector('#Name');
const Email = document.querySelector('#mail');
const sub = document.querySelector('#Sub');
const msg = document.querySelector('#Msg');
const form = document.querySelector('#form');

form.addEventListener('submit',(e)=>{
 e.preventDefault();
     fetchJsonData();
})
function fetchJsonData(){
  const NameInput = Name.value;
  const EmailInput=Email.value;
  const Sub=sub.value;
  const MsgInput=msg.value;
  let userData={
    Name: NameInput,
    Email:EmailInput,
    Subject:Sub,
    Message:MsgInput
  }
  let div=document.createElement('div');
  div.id='jsonOutput';
  form.parentNode.appendChild(div);
  div.innerHTML="<pre>"+JSON.stringify(userData,null,3)+"</pre>";
  
}