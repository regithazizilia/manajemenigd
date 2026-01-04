document.addEventListener('DOMContentLoaded', function() {
    const developers = document.querySelectorAll('.developer');

    developers.forEach(function(developer) {
        // Tambahkan kelas "move" ke setiap developer untuk memulai animasi secara otomatis
        developer.classList.add('move');
    });
});
