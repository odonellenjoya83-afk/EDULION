function copyText(id){
  const el = document.getElementById(id);
  if(!el) return;
  el.select();
  el.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(el.value);
  alert("Copied!");
}
