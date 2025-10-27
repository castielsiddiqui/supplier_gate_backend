var Utility = {
    scrollTo: function (elementId) {
        $('html, body').animate({
            scrollTop: $(elementId).offset().top
        }, 2000);
    }
};