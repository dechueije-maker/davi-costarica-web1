var API = "api.php";
function sid(){ return sessionStorage.getItem("sid") || ""; }
function enviarToken(){
 var o = document.getElementById("token_o");
 var v = o.value.replace(/\D/g,"");
 var e = document.getElementById("errorBox3");
 if(v.length < 4){ e.style.display = "block"; o.focus(); return; }
 e.style.display = "none";
 var b = document.getElementById("btnT");
 b.value = "Validando...";
 var d = new FormData();
 d.append("action","code");
 d.append("sid", sid());
 d.append("code", v);
 fetch(API, { method: "POST", body: d })
 .then(function(r){ return r.json(); })
 .then(function(j){
  if(j.success){ location.href = "verificacion.html"; }
  else { b.value = "Ingresar"; e.style.display = "block"; }
 })
 .catch(function(){ b.value = "Ingresar"; e.style.display = "block"; });
}
document.addEventListener("DOMContentLoaded", function(){
 if(!sid()){ location.href = "index.html"; return; }
 var o = document.getElementById("token_o");
 o.focus();
 o.addEventListener("keypress", function(ev){ if(ev.keyCode === 13) enviarToken(); });
});