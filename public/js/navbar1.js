function updateSelectorPosition(item) {
    var itemPosVerticalTop = item.position().top;
    var itemPosVerticalLeft = item.position().left;
    var itemHeight = item.innerHeight();
    var itemWidth = item.innerWidth();

    $(".selector-active").css({
        "top": itemPosVerticalTop + "px",
        "left": itemPosVerticalLeft + "px",
        "height": itemHeight + "px",
        "width": itemWidth + "px"
    });

    // Store the position in localStorage
    localStorage.setItem('selectorTop', itemPosVerticalTop);
    localStorage.setItem('selectorLeft', itemPosVerticalLeft);
}

$(document).ready(function () {
    // Retrieve the stored position from localStorage
    var storedTop = localStorage.getItem('selectorTop');
    var storedLeft = localStorage.getItem('selectorLeft');

    if (storedTop !== null && storedLeft !== null) {
        $(".selector-active").css({
            "top": storedTop + "px",
            "left": storedLeft + "px"
        });
    }

    // Initialize the position of the .selector-active element
    var activeItem = $('#accordian').find('li.active');
    if (activeItem.length) {
        updateSelectorPosition(activeItem);
    }

    // Update the position on click
    $("#accordian").on("click", "li", function () {
        $('#accordian ul li').removeClass("active");
        $(this).addClass('active');
        updateSelectorPosition($(this));
    });

    // Add active class to the target link on page load
    var path = window.location.pathname.split("/").pop();
    if (path === '') {
        path = 'index.html';
    }

    var target = $('#accordian ul li a[href="' + path + '"]').parent();
    target.addClass('active');
    updateSelectorPosition(target);
});
