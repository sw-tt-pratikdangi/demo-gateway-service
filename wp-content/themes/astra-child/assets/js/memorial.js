jQuery(function ($) {

    function loadMemorials(page = 1) {

        $.ajax({

            url: memorial_ajax.ajax_url,

            type: 'POST',

            data: {

                action: 'gateway_memorial_search',

                nonce: memorial_ajax.nonce,

                search: $('#memorial-search').val(),

                brand: $('#brand-slug').val(),

                page: page

            },

            beforeSend: function(){

                $('#gateway-memorial-results').css('opacity','.5');

            },

            success:function(response){

                $('#gateway-memorial-results').html(response);

                $('#gateway-memorial-results').css('opacity','1');

            },

            error:function(xhr){

                console.log(xhr.responseText);

            }

        });

    }

    let timer;

    $('#memorial-search').on('keyup',function(){

        clearTimeout(timer);

        timer = setTimeout(function(){

            loadMemorials(1);

        },400);

    });

    $(document).on('click','.page-numbers',function(e){

        e.preventDefault();

        let page = 1;

        const href = $(this).attr('href');

        if(href){

            const match = href.match(/page=([0-9]+)/);

            if(match){

                page = match[1];

            }

        }

        loadMemorials(page);

    });

});