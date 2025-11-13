// On page load, hide the filter by default
jQuery(window).on("load", function() {
    // On page load, hide the filter by default
    localStorage.setItem("filterVisible", false); // Reset the filter visibility to hidden
    
    // Ensure the filter is hidden
    jQuery(".campaign__filter").addClass("af-d-none").removeClass("active");
});