// Code goes here

$(document).ready(function() {
  var specialKeys = new Array();
  specialKeys.push(8);
  specialKeys.push(13);
  var isvalid;
  
 /* $(".alphabets").bind("keypress", function(e) {
    var keyCode = e.which ? e.which : e.keyCode
    var ret = ((keyCode >= 65 && keyCode <= 90) || (keyCode >= 97 && keyCode <= 122) || (keyCode == 32) || specialKeys.indexOf(keyCode) != -1);
    return ret;
  });
  $(".alphabets,.email_Id,.pass-word,.phoneNumber,#position").bind("keyup", function(e) {
    var fieldVal = $(this).val();
    var spnid = this.id;
    spnid = "spn" + spnid;
    if (fieldVal == '' || fieldVal == null || fieldVal == undefined) {
      $("#" + spnid).show();
      isvalid = false;
      this.focus();
    } else {
      $("#" + spnid).hide();
    }
    return isvalid;
  });
  $(".nameval").bind("blur", function(e) {
    var fieldVal = $(this).val();
    var spnid = this.id;
    spnid = "spn" + spnid;
    if (fieldVal != '' && fieldVal != null && fieldVal != undefined && (fieldVal.length < 3 || fieldVal.length > 50)) {
      $("#" + spnid).text("Name should be between 3 to 50 characters");
      $("#" + spnid).show();
      isvalid = false;
      this.focus();
    } else {
      $("#" + spnid).text("Please enter Name");
      $("#" + spnid).hide();
    }
    return isvalid;
  });
  $(".email_Id").bind("blur", function() {
    var emailvalue = $(this).val();
    var email = this.id;
    var spnid = "spn" + email;
    var filter = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;
    var isvalid = filter.test(emailvalue) || (emailvalue) == '';
    if (!isvalid) {
      $("#" + spnid).text("Please enter  email in the valid format");
      $("#" + spnid).show();
      this.focus();
    } else {
      $("#" + spnid).text("Please enter  Email");
      $("#" + spnid).hide();
    }
    return isvalid;
  });*/
  $(".phoneNumber").bind("blur", function() {
    var phonevalue = $(this).val();
    var spnid = this.id;
    spnid = "spn" + spnid;
    var filter = /^[0]?[6789]\d{9}$/;
    var isvalid = filter.test(phonevalue) || (phonevalue) == '';
    if (!isvalid) {
      $("#" + spnid).text("10 digit valid mobile number");
      $("#" + spnid).show();
      this.focus();
    } else {
      $("#" + spnid).text("Enter mobile number");
      $("#" + spnid).hide();
    }
    return isvalid;
  });
  $(".phoneNumber").bind("keypress", function(e) {
    var keyCode = e.which ? e.which : e.keyCode
    var phonevalue = $(this).val();
    var ret = ((keyCode >= 48 && keyCode <= 57 && phonevalue.length < 10) || specialKeys.indexOf(keyCode) != -1);
    return ret;
  });
  var isValid = false;
          
   $(".landline").bind("blur", function() {
    var landline = $(this).val();
    var spnid = this.id;
    spnid = "spn" + spnid;
    var filter =/^[0-9-+()]*$/;
	
    var isvalid = filter.test(landline) || (landline) == '';
    if (!isvalid) {
      $("#" + spnid).text("Enter valid landline no (Ex. 040-12345678)");
      $("#" + spnid).show();
      this.focus();
    } else {
      $("#" + spnid).text("Enter landline");
      $("#" + spnid).hide();
    }
    return isvalid;
  });
  /*$(".landline").bind("keypress", function(e) {
    var keyCode = e.which ? e.which : e.keyCode
    var landline = $(this).val();
    var ret = ((keyCode >= 48 && keyCode <= 57 && phonevalue.length < 10) || specialKeys.indexOf(keyCode) != -1);
    return ret;
  }); */
 /* $(".position").bind("change", function() {
    var fieldVal = $(this).val();
    var spnid = $(this).attr('id');
    spnid = "spn" + spnid;
    if (fieldVal == '' || fieldVal == null || fieldVal == undefined || fieldVal == "Select Position") {
      $("#" + spnid).show();
      isvalid = false;
      this.focus();
    } else {
      $("#" + spnid).hide();
      $(this).blur();
    }
  });
  (function($) {
    $.fn.checkFileType = function(options) {
      var defaults = {
        allowedExtensions: [],
        success: function() {},
        error: function() {}
      };
      options = $.extend(defaults, options);
      return this.each(function() {
        $(this).on('change', function() {
          var value = $(this).val(),
            file = value.toLowerCase(),
            extension = file.substring(file.lastIndexOf('.') + 1);
          if ($.inArray(extension, options.allowedExtensions) == -1) {
            options.error();
            $(this).focus();
          } else {
            options.success();
          }
        });
      });
    };
  })(jQuery);
  $(function() {
   /* $('#fileUpload').checkFileType({
      allowedExtensions: ['docx', 'doc', 'pdf'],
      success: function() {
        alert('File uploaded Successfully');
      },
      error: function() {
        alert('Please select valid file (ex:doc,docx,pdf)');
      }
    }); 
  }); */
$("#btnSubmit").bind("click", function() {
    var isvalid;
    var isvalid = true;
  //  $(".email_Id,.phoneNumber,.alphabets,.position,.fileupload").each(function() {
	 /*  $("#name,.phonenumber,.description,.address,#contactName,.email_Id,.Address").each(function() {
      var fieldVal = $(this).val();
      var spnid = this.id;
      spnid = "spn" + spnid;
      if (fieldVal == '' || fieldVal == null || fieldVal == undefined) {
        $("#" + spnid).show();
        isvalid = false;
      } else {
        $("#" + spnid).hide();
        $(this).blur();
      }
    }); 
    $(".position").each(function() {
      var fieldVal = $(this).val();
      var spnid = $(this).attr('id');
      spnid = "spn" + spnid;
      if (fieldVal == '' || fieldVal == null || fieldVal == undefined || fieldVal == "Select Service") {
        $("#" + spnid).show();
        isvalid = false;
        this.focus();
      } else {
        $("#" + spnid).hide();
        $(this).blur();
      }
    });
    return isvalid; */
  }); 
});