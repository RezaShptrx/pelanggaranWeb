$(document).ready(function() {
    $('.keyword').on('keyup', function() {
        var kw = encodeURIComponent($('.keyword').val() || "");
        var tipe = encodeURIComponent($('input[name="tipe"]').val() || "semua");
        $.get("../ajax/cariguru.php?keyword=" + kw + "&tipe=" + tipe, function(data) {
            $('#container_guru').html(data);
        });
    });
});
