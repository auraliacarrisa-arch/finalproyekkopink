// preview gambar sebelum diupload
var inputGambar = document.getElementById('gambar');
if (inputGambar) {
    inputGambar.addEventListener('change', function () {
        var file = this.files[0];
        if (!file) return;

        var preview = document.getElementById('preview-baru');
        if (!preview) {
            preview = document.createElement('img');
            preview.id = 'preview-baru';
            preview.className = 'foto-preview';
            this.parentNode.insertBefore(preview, this.nextSibling);
        }
        preview.src = URL.createObjectURL(file);
    });
}

// pesan sukses hilang sendiri setelah 4 detik
var pesanSukses = document.querySelector('.alert-sukses');
if (pesanSukses) {
    setTimeout(function () {
        pesanSukses.style.display = 'none';
    }, 4000);
}
