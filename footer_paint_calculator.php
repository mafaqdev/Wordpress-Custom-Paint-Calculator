<?php

/**
 * The template for displaying the footer
 */

?>
<?php echo do_shortcode('[paint_price_calculator]');?>

<script>

$(document).ready(function () {
	
    function calculate_paint() {
        var squarem = 0;
        var tins = 0;

        if(jQuery(this).hasClass('paint-items')) {
            if(jQuery(this).val() == 'Wall') {
                jQuery('.paint-items[value="Room"]').removeClass('active');
            }
            if(jQuery(this).val() == 'Room') {
                jQuery('.paint-items[value="Wall"]').removeClass('active');
            }

            if(jQuery(this).val() == 'Ceiling') {
                jQuery('.sizing.width').removeClass('d-none');
            }
            jQuery(this).toggleClass('active');

        }

        var paintitems = jQuery('.paint-items.active')
                .map(function() { 
                    return jQuery(this).val(); 
                }).get();
                
        // Show/Hide based on type
        if(jQuery(this).hasClass('paint-items')) {
            jQuery('.sizing.height').removeClass('d-none');
            if(jQuery.inArray('Wall', paintitems  > -1)) {
                jQuery('.sizing.width').addClass('d-none');
                jQuery('.doors_wrapper').removeClass('d-none');
                jQuery('.window_wrapper').removeClass('d-none');
            }

            if(jQuery.inArray('Room', paintitems)  > -1) {
                jQuery('.sizing.width').removeClass('d-none');
                jQuery('.doors_wrapper').removeClass('d-none');
                jQuery('.window_wrapper').removeClass('d-none');
            }

            if(jQuery.inArray('Room', paintitems) == -1 && jQuery.inArray('Wall', paintitems) == -1) {
                jQuery('.doors_wrapper').addClass('d-none');
                jQuery('.window_wrapper').addClass('d-none');

                if(jQuery.inArray('Ceiling', paintitems) > -1) {
                    jQuery('.sizing.height').addClass('d-none');
                }
            }

            if(jQuery.inArray('Ceiling', paintitems) > -1) {
                jQuery('.sizing.width').removeClass('d-none');
            }
        }

        if(jQuery(this).hasClass('doors')) {
            jQuery('.doors').removeClass('active');
            jQuery(this).addClass('active');
        }

        if(jQuery(this).hasClass('windows')) {
            jQuery('.windows').removeClass('active');
            jQuery(this).addClass('active');
        }

        if(jQuery(this).hasClass('repaint')) {
            jQuery('.repaint').removeClass('active');
            jQuery(this).addClass('active');
        }

        
        if(jQuery(this).hasClass('darksurface')) {
            jQuery('.darksurface').removeClass('active');
            jQuery(this).addClass('active');

            if(jQuery(this).val() == "Yes") {
                jQuery('.primerneeded').removeClass('d-none');
            } else {
                jQuery('.primerneeded').addClass('d-none');
            }
        }

        var doorsval = jQuery('.doors.active').val();
        var windowsval = jQuery('.windows.active').val();
        var repaintval = jQuery('.repaint.active').val();
        var darksurfaceval = jQuery('.darksurface.active').val();
        var width = jQuery('.sizing.width').val();
        var height = jQuery('.sizing.height').val();
        var length = jQuery('.sizing.length').val();

        // Room
        if(jQuery.inArray('Room', paintitems) > -1) {
            // Remove Wall if Room selected
            squarem += (length * height * 2) + (height * width * 2);
        }

        // Walls
        if(jQuery.inArray('Wall', paintitems) > -1) {
            squarem += (length * height);
        }
        
        // Ceiling
        if(jQuery.inArray('Ceiling', paintitems) > -1) {
            squarem += (length * width);
        }

        // Trimmings
        if(jQuery.inArray('Trimmings', paintitems) > -1) {
            if(jQuery.inArray('Room', paintitems) > -1) {
                squarem += (length * 0.15 * 2) + (width * 0.15 * 2);
            }
            if(jQuery.inArray('Wall', paintitems) > -1) {
                squarem += (length * 0.15);
            }
        }

        if(jQuery.inArray('Room', paintitems) > -1 || jQuery.inArray('Wall', paintitems) > -1) {
            if(doorsval > 0 && doorsval != 'None') {
                squarem -= (1.6 * doorsval)
            }

            if(windowsval > 0 && windowsval != 'None') {
                squarem -= (1 * windowsval)
            }
        }

        if(squarem < 0) {
            squarem = 0
        } else {
            squarem = Math.ceil(squarem);
        }
        jQuery('.squarem').text(squarem);
        var tins = (squarem  / 9) //as 1 Litre paint cover 8-10 meter square area, so using 9 as an average value  
        jQuery('.tins').text(Math.ceil(tins));
    }
    jQuery(document).on('change', '#paint-calculator input', calculate_paint)
    jQuery(document).on('click', '#paint-calculator button', calculate_paint)

});
	
</script>

</body>

</html>
