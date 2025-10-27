<?php
/**
 * Created by PhpStorm.
 * User: islam
 * Date: 24/12/15
 * Time: 08:20 ص
 */
?>
<script>
    $("#handling_routines").sortable({
        snap: '.list-group-item',
        containment: '.contain_routines',
        update: function () {
            $('#handling_routines li').each(function (index) {
                $(this).children('span:first-child').html("Line Manager#: " + parseInt(index+1) + " ");
                $(this).children('input').attr('name','manager['+ parseInt(index+1).toString() + ']');
            })
        }
    });
    function attachRemoveEvent() {
        $("button[data-removes]").click(function(){
            $(this).closest($(this).attr("data-removes")).remove();
        });
    }
    function AddHandlingRoutine() {
        var id = parseInt($('#user_sel').val());
        var _index = parseInt($("#handling_routines > li").length+1);
        var list_items = $("#handling_routines li");
        var can_continue = true;
        list_items.each(function (idx) {
            against = parseInt($("input[name='manager[" + parseInt(idx+1) + "]']").val());
            console.log("Matching " + id.toString() + " against "+ against.toString());
            if (id == against ) can_continue = false;
            console.log("Result: "+ can_continue.toString());
        });
        $('#add_handler_error').remove();
        if (!can_continue) {
            $('#add_handling_routine_selections').append('<div id="add_handler_error" class="alert alert-danger display-hide" style="display: block;">' +
                    '<button class="close" data-close="alert"></button>' +
                    'The user is already added to the list.' +
                    '</div>');
            return;
        }
        else {
            $('#add_handler_error').remove();
        }
        $("#handling_routines").append(
                '<li class="list-group-item">' +
                '<span class="label label-info">Line Manager#:' + _index + ' </span>' +
                '<span class="label label-primary">' + $("#user_sel option:selected").text() + '</span>' +
                '<button role="button" type="button" class="btn pull-right btn-xs btn-danger" data-removes="li"><i class="fa fa-minus"></i> Remove</button> ' +
                '<input type="hidden" name="manager[' + _index + ']" value="' + id + '">' +
                '</li>'
        );
        attachRemoveEvent();
    }
    attachRemoveEvent();
    // Javascript to enable link to tab
    var url = document.location.toString();
    if (url.match('#')) {
        $('.nav-pills a[href=#' + url.split('#')[1] + ']').tab('show');
    }

    // Change hash for page-reload
    $('.nav-tabs a').on('shown.bs.tab', function (e) {
        window.location.hash = e.target.hash;
    });
    $('.geo-home-map-canvas').height(300);
    $('.geo-current-map-canvas').height(300);

    $('#geo-current-country').geocomplete({
        map: $('.geo-current-map-canvas'),
        location: '{{$user->current_address}}'
    });
    $('#geo-home-country').geocomplete({
        map: $('.geo-home-map-canvas'),
        location: '{{$user->home_country_address}}'
    });
</script>
