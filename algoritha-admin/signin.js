(() => {
  const reveal=document.querySelector('.reveal');
  const input=document.getElementById('pwd');
  reveal.addEventListener('click',()=>{
    const show=input.type==='password';
    input.type=show?'text':'password';
    reveal.setAttribute('aria-pressed', String(show));
    reveal.setAttribute('aria-label',show?'Hide password':'Show password');
  });
  const form=document.getElementById('signIn');
  const submit=form.querySelector('[type=submit]');
  form.addEventListener('submit',event=>{
    if(!event.defaultPrevented) submit.disabled=true;
  });
  window.addEventListener('pageshow',()=>submit.disabled=false);
})();
