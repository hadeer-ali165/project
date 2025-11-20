// main.js - shared behaviors (language toggle, navbar scroll effect, simple routing helpers)
(function(){
  window.CafeLang = {
    lang: 'en',
    toggle: function(){
      this.lang = this.lang === 'en' ? 'ar' : 'en';
      document.dispatchEvent(new CustomEvent('cafe:langChange', { detail: this.lang }));
      var btn = document.querySelector('.lang-toggle');
      if(btn) btn.textContent = (this.lang === 'en' ? 'عربي' : 'English');
    }
  };

  var nav = document.querySelector('.navbar');
  if(nav){
    window.addEventListener('scroll', function(){
      if(window.scrollY > 30) nav.classList.add('scrolled');
      else nav.classList.remove('scrolled');
    });
  }

  document.addEventListener('click', function(e){
    var a = e.target.closest('a[data-link]');
    if(a){
      e.preventDefault();
      var href = a.getAttribute('href');
      window.location.href = href;
    }
  });

  window.CafeHelpers = {
    formatCurrency: function(v){ return '$' + Number(v).toFixed(2); }
  };

  document.addEventListener('cafe:langChange', function(ev){
    console.log('Language changed to', ev.detail);
  });

})();
