jQuery(document).ready(function($){

    var mediaUploader;

    $('#upload_image_button').click(function(e){
        e.preventDefault();

        if(mediaUploader){
            mediaUploader.open();
            return;
        }

        mediaUploader = wp.media({
            title: 'Choose Image',
            button: { text: 'Use Image' },
            multiple: false
        });

        mediaUploader.on('select', function(){
            var attachment = mediaUploader.state().get('selection').first().toJSON();

            $('#team_image').val(attachment.url);
            $('#team_image_preview').attr('src', attachment.url).show();
        });

        mediaUploader.open();
    });

    $('#remove_image_button').click(function(){
        $('#team_image').val('');
        $('#team_image_preview').hide();
    });

});