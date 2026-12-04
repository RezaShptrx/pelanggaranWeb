$(document).ready(function() {
    function loadData() {
        var keyword = encodeURIComponent($('.keyword').val() || "");
        var kelas = encodeURIComponent($('.filter-kelas').val() || "");
        var jurusan = encodeURIComponent($('.filter-jurusan').val() || "");

        $.get("../ajax/carisiswa.php?keyword=" + keyword + "&kelas=" + kelas + "&jurusan=" + jurusan, function(data) {
            $('#container_siswa').html(data);
        });
    }

    $('.keyword').on('keyup', function() {
        loadData();
    });
});
