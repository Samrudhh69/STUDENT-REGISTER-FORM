$(function(){
  const $form=$("#registrationForm");
  const today=new Date().toISOString().split("T")[0];
  $("#dob").attr("max",today);
  function error($el,msg){$el.closest(".field").addClass("invalid").find(".error").text(msg);}
  function clear($el){$el.closest(".field").removeClass("invalid").find(".error").text("");}
  $form.find("input,select,textarea").on("input change",function(){clear($(this));});
  $("#phone").on("input",function(){this.value=this.value.replace(/\D/g,"").slice(0,10);});
  $form.on("submit",function(e){
    let ok=true;
    ["#full_name","#dob","#gender","#email","#phone","#address","#college","#course","#study_year","#qualification"].forEach(function(s){
      const $el=$(s);if(!$el.val()||!$el.val().trim()){error($el,"This field is required.");ok=false;}
    });
    const email=$("#email").val().trim();
    if(email&&!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){error($("#email"),"Enter a valid email address.");ok=false;}
    const phone=$("#phone").val().trim();
    if(phone&&!/^[0-9]{10}$/.test(phone)){error($("#phone"),"Enter a valid 10-digit mobile number.");ok=false;}
    if($("#dob").val()&&$("#dob").val()>today){error($("#dob"),"Date of birth cannot be in the future.");ok=false;}
    if(!$("#declaration").is(":checked")){$(".declaration-error").text("Please confirm the declaration.");ok=false;}else{$(".declaration-error").text("");}
    if(!ok){e.preventDefault();$(".field.invalid").first().find("input,select,textarea").trigger("focus");}
  });
  $form.on("reset",function(){setTimeout(function(){$(".field").removeClass("invalid");$(".error").text("");},0);});
});