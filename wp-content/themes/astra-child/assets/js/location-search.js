jQuery(function ($) {
  function loadLocations(page) {
    if (typeof page === "undefined") {
      page = 1;
    }
    var brand = $("[name=brand]").val();
    var zip = $("[name=zip_code]").val();
    var address = $("[name=address]").val();
    $.ajax({
      url: locationSearch.ajaxurl,

      type: "POST",

      data: {
        action: "location_search",

        brand: brand,

        zip_code: zip,

        address: address,
      },

      beforeSend: function () {
        $("#location-results").html("Searching...");
      },

      success: function (response) {
        $("#location-results").html(response);
      },
    });
  }
  $("#location-search-form").on("submit", function (e) {
    e.preventDefault();
      loadLocations();
  });

  $('#clear-location-filter').on('click', function (e) {

    e.preventDefault();

    $("[name=brand]").val('').trigger('change');
    $("[name=zip_code]").val('');
    $("[name=address]").val('');

    loadLocations(0);

});
});

