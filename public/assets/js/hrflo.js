/**
 * Created by islam on 17/01/16.
 */
var HRFlo = {
  init: function(){
      //Enable the sidebar
      $('.sidebar').metisMenu();
      //Enable the Date Pickers
      $('.has-date-picker').datepicker({
          format:"yyyy-mm-dd"
      });
      //Alas at last hide the page loader
      $('#loader-wrapper').hide();
  }
};