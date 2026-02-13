jQuery(document).ready(function($) {
    var mkp_media_frame;

    // Function to update the image list and hidden input
    function update_360_images_field() {
        var image_ids = [];
        $('#mkp_360_images_container .mkp_360_images_list li').each(function() {
            image_ids.push($(this).data('image_id'));
        });
        $('#term_meta_360_images').val(image_ids.join(','));
    }

    // Open the media uploader when the button is clicked
    $(document).on('click', '.mkp_add_360_images_button', function(event) {
        event.preventDefault();

        var $button = $(this);
        var $container = $button.closest('#mkp_360_images_container');
        var $imageList = $container.find('.mkp_360_images_list');
        var $hiddenInput = $container.find('#term_meta_360_images');

        // If the media frame already exists, reopen it.
        if (mkp_media_frame) {
            mkp_media_frame.open();
            return;
        }

        // Create a new media frame
        mkp_media_frame = wp.media({
            title: 'Select 360 Product Images',
            button: {
                text: 'Use these images'
            },
            multiple: true // Allow selection of multiple images
        });

        // When an image is selected in the media frame...
        mkp_media_frame.on('select', function() {
            var selection = mkp_media_frame.state().get('selection');
            
            // Clear existing images if not appending (e.g., if re-editing)
            // For this implementation, we'll replace the list with new selection
            $imageList.empty(); 

            selection.each(function(attachment) {
                var attachment_id = attachment.id;
                var attachment_url = attachment.attributes.sizes.thumbnail ? attachment.attributes.sizes.thumbnail.url : attachment.attributes.url;
                
                // Add the image to the list
                $imageList.append(
                    '<li data-image_id="' + attachment_id + '">' +
                        '<img src="' + attachment_url + '" style="max-width:100px; height:auto; margin-right:5px;">' +
                        '<a href="#" class="mkp_remove_360_image button button-small">x</a>' +
                    '</li>'
                );
            });

            update_360_images_field();
        });

        // Open the media frame
        mkp_media_frame.open();
    });

    // Remove image from the list
    $(document).on('click', '.mkp_remove_360_image', function(event) {
        event.preventDefault();
        $(this).closest('li').remove();
        update_360_images_field();
    });

    // Initialize the image list on edit screen load
    // This populates the list with existing images when editing a term
    if ($('#term_meta_360_images').length && $('#term_meta_360_images').val() !== '') {
        var existing_image_ids = $('#term_meta_360_images').val().split(',');
        var $imageList = $('#mkp_360_images_container .mkp_360_images_list');
        
        $.each(existing_image_ids, function(index, image_id) {
            // Fetch image URL for thumbnail
            // This requires an AJAX call or pre-rendered HTML from PHP
            // For simplicity, we'll assume the PHP part already renders it on edit screen
            // If not, a separate AJAX call would be needed here to get attachment URLs
            // For now, we rely on the PHP rendering in mkp_edit_360_images_field_to_subkategori_produk
            // If this is not sufficient, we'd need to add a wp_ajax hook.
        });
    }
});
