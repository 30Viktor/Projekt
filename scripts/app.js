console.log("app.js załadowany");

$(document).ready(function() {

    $("#search").on("keyup", function () {
        const fraza = $(this).val().trim();
        if (fraza.length < 2) {
            $("#wyniki-szukania").html("");
            return;
        }
        $.get("search_car_ajax.php", { fraza: fraza }, function (response) {
            $("#wyniki-szukania").html(response);
        });
    });

    $(document).on("click", ".fav-toggle", function () {
        const button = $(this);
        const carId = button.data("car-id");

        $.post("toggle_fav_car.php", { id_car: carId }, function (response) {
            response = response.trim();
            if (response === "dodano") {
                button.html('❤ Usuń z ulubionych');
            } else if (response === "usunieto") {
                button.html('🤍 Dodaj do ulubionych');
            }
        });
    });
});
