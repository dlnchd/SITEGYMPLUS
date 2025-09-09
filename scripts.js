// scripts.js
document.querySelector('.nav-toggle').addEventListener('click',()=>{
  document.querySelector('.nav').classList.toggle('active');
});
// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(link=>{
  link.addEventListener('click', e=>{
    e.preventDefault();
    const target=document.querySelector(link.getAttribute('href'));
    target.scrollIntoView({behavior:'smooth'});
  });
});
