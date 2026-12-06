(function(){
  var hdr=document.getElementById('hdr'),mb=document.getElementById('menuBtn');
  if(hdr&&mb){
    mb.addEventListener('click',function(){var o=hdr.classList.toggle('open');mb.setAttribute('aria-expanded',o?'true':'false');});
    document.querySelectorAll('#nav a').forEach(function(a){a.addEventListener('click',function(){hdr.classList.remove('open');mb.setAttribute('aria-expanded','false');});});
  }
  // Privacy & cookie settings: re-open Google's consent message where it applies
  document.querySelectorAll('[data-privacy-settings]').forEach(function(b){b.addEventListener('click',function(){
    window.googlefc=window.googlefc||{};window.googlefc.callbackQueue=window.googlefc.callbackQueue||[];
    window.googlefc.callbackQueue.push(function(){if(typeof window.googlefc.showRevocationMessage==='function')window.googlefc.showRevocationMessage();});
    if(!window.googlefc.showRevocationMessage){var p=document.querySelector('a[href*="privacy/"]');location.href=(p?p.getAttribute('href').split('#')[0]:'/privacy/')+'#consent';}
  });});
})();
