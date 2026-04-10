function login(){
let email=document.getElementById("email").value;
let password=document.getElementById("password").value;

fetch('backend/login.php',{
method:'POST',
headers:{'Content-Type':'application/x-www-form-urlencoded'},
body:`email=${email}&password=${password}`
})
.then(res=>res.text())
.then(data=>{
if(data==="success"){
alert("Login success");
window.location="index.html";
}else{
alert("Wrong login");
}
});
}

function addToCart(id){
fetch('backend/add_to_cart.php',{
method:'POST',
headers:{'Content-Type':'application/x-www-form-urlencoded'},
body:`product_id=${id}`
})
.then(res=>res.text())
.then(data=>alert(data));
}

if(window.location.pathname.includes("cart.html")){
fetch('backend/get_cart.php')
.then(res=>res.json())
.then(data=>{
let html="";
data.forEach(item=>{
html+=`
<p>${item.name} ₹${item.price}
<button onclick="removeItem(${item.id})">Remove</button></p>`;
});
document.getElementById("cart").innerHTML=html;
});
}

function removeItem(id){
fetch('backend/remove_item.php',{
method:'POST',
headers:{'Content-Type':'application/x-www-form-urlencoded'},
body:`id=${id}`
}).then(()=>location.reload());
}