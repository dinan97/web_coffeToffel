document.addEventListener('DOMContentLoaded', function(){
  console.log('Coffee Toffee — main.js loaded');
  var navToggle = document.getElementById('navToggle');
  var mainNav = document.getElementById('mainNav');
  if(navToggle){
    navToggle.addEventListener('click', function(){
      var expanded = this.getAttribute('aria-expanded') === 'true';
      this.setAttribute('aria-expanded', String(!expanded));
      if(mainNav){
        if(!expanded) mainNav.style.display = 'block'; else mainNav.style.display = '';
      }
    });
  }
});
