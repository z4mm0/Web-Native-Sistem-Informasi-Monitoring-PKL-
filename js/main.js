// main.js - global helpers
document.addEventListener('DOMContentLoaded', function(){
  // simple DOM helper for query
  window.$ = (sel, ctx=document) => ctx.querySelector(sel);
  window.$$ = (sel, ctx=document) => Array.from(ctx.querySelectorAll(sel));
});
