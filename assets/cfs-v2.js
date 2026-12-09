(function(){
  var hdr=document.getElementById('hdr'),mb=document.getElementById('menuBtn');
  if(hdr&&mb){
    var nav=document.getElementById('nav');
    if(nav&&!nav.querySelector('.nav-cta-mobile')){
      var cta=hdr.querySelector('.hdr-cta');
      if(cta){var m=document.createElement('a');m.className='btn btn-g nav-cta-mobile';m.href=cta.getAttribute('href')||'/request-assessment/';m.textContent=cta.textContent.trim()||'Request Assessment';nav.appendChild(m);}
    }
    mb.addEventListener('click',function(){var o=hdr.classList.toggle('open');mb.setAttribute('aria-expanded',o?'true':'false');});
    document.querySelectorAll('#nav a').forEach(function(a){a.addEventListener('click',function(){hdr.classList.remove('open');mb.setAttribute('aria-expanded','false');});});
  }
  var c2=document.getElementById('cfs2Hdr'),c2n=document.getElementById('cfs2Nav');
  if(c2&&c2n&&!c2n.querySelector('.cfs2-cta-mobile')){
    var c2cta=c2.querySelector('.cfs2-cta');
    if(c2cta){var m2=document.createElement('a');m2.className='cfs2-cta-mobile';m2.href=c2cta.getAttribute('href')||'/request-assessment/';m2.textContent=c2cta.textContent.trim()||'Request Assessment';c2n.appendChild(m2);}
  }
  // Privacy & cookie settings: re-open Google's consent message where it applies
  document.querySelectorAll('[data-privacy-settings]').forEach(function(b){b.addEventListener('click',function(){
    window.googlefc=window.googlefc||{};window.googlefc.callbackQueue=window.googlefc.callbackQueue||[];
    window.googlefc.callbackQueue.push(function(){if(typeof window.googlefc.showRevocationMessage==='function')window.googlefc.showRevocationMessage();});
    if(!window.googlefc.showRevocationMessage){var p=document.querySelector('a[href*="privacy/"]');location.href=(p?p.getAttribute('href').split('#')[0]:'/privacy/')+'#consent';}
  });});
})();
