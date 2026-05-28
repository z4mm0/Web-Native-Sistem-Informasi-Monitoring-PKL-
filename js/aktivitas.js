// aktivitas.js - client-side enhancements for aktivitas page
document.addEventListener('DOMContentLoaded', function(){
  var form = document.querySelector('.form-card');
  if (!form) return;

  // file preview and size hint
  var fileInput = form.querySelector('input[type=file][name="foto"]');
  if (fileInput){
    var previewBox = document.createElement('div');
    previewBox.style.marginTop = '8px';
    form.querySelector('.form-row').appendChild(previewBox);

    fileInput.addEventListener('change', function(){
      previewBox.innerHTML = '';
      var f = fileInput.files[0];
      if (!f) return;
      var maxSize = 3 * 1024 * 1024; // 3MB
      if (f.size > maxSize){
        alert('Ukuran file terlalu besar. Maksimal 3 MB.');
        fileInput.value = '';
        return;
      }
      if (!f.type.startsWith('image/')) return;
      var img = document.createElement('img');
      img.style.maxWidth = '240px';
      img.style.maxHeight = '160px';
      img.style.display = 'block';
      img.style.borderRadius = '6px';
      img.style.marginTop = '8px';
      previewBox.appendChild(img);
      var reader = new FileReader();
      reader.onload = function(e){ img.src = e.target.result }
      reader.readAsDataURL(f);
    });
  }

  // simple client-side validation
  form.addEventListener('submit', function(e){
    var tanggal = form.querySelector('#tanggal');
    var uraian = form.querySelector('#uraian');
    if (tanggal && tanggal.value.trim() === ''){
      e.preventDefault(); alert('Masukkan tanggal.'); tanggal.focus(); return false;
    }
    if (uraian && uraian.value.trim() === ''){
      e.preventDefault(); alert('Uraian harus diisi.'); uraian.focus(); return false;
    }
  });
});
