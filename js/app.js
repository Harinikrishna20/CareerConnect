(function($){
  function roleToggle(){
    var role=$('input[name="role"]:checked').val();
    $('.jobseeker-fields').prop('hidden',role!=='jobseeker');
    $('.employer-fields').prop('hidden',role!=='employer');
    $('.register-role-card').removeClass('selected').has('input:checked').addClass('selected');
    $('[data-employer-required]').prop('required',role==='employer');
  }
  $(document).on('change','input[name="role"]',roleToggle);
  roleToggle();

  function updatePasswordStrength(){
    var password=$('#registerPassword').val()||'';
    var score=0;
    if(password.length>=8)score++;
    if(password.length>=12)score++;
    if(/[A-Z]/.test(password)&&/[a-z]/.test(password))score++;
    if(/[0-9\W]/.test(password))score++;
    $('.password-meter-track').attr('data-strength',score);
    $('#passwordStrength').text(password.length===0?'Use 8 or more characters for a stronger password.':score<2?'Add more characters for a stronger password.':score<4?'Good start—add a number or symbol.':'Strong password');
  }
  $('#registerPassword').on('input',updatePasswordStrength);
  $('[data-password-toggle]').on('click',function(){
    var input=$('#'+$(this).attr('data-password-toggle'));
    var show=input.attr('type')==='password';
    input.attr('type',show?'text':'password');
    $(this).text(show?'Hide':'Show').attr('aria-label',show?'Hide password':'Show password');
  });
  $('#registerForm').on('submit',function(event){
    var password=$('[name="password"]').val(),confirm=$('[name="confirm_password"]').val();
    var email=$('[name="email"]').val(),mobile=$('[name="mobile"]').val();
    var role=$('input[name="role"]:checked').val(),message='';
    if(!$('[name="name"]').val().trim())message='Please enter your full name.';
    else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email))message='Enter a valid email address.';
    else if(!/^[0-9+\-\s]{10,15}$/.test(mobile.trim()))message='Enter a valid mobile number.';
    else if(password.length<8)message='Password must contain at least 8 characters.';
    else if(password!==confirm)message='Your passwords do not match.';
    else if(role==='employer'&&!$('[name="company_name"]').val().trim())message='Enter your company name to continue.';
    if(message){
      event.preventDefault();
      $('#registerClientError').text(message).prop('hidden',false);
      $('#registerClientError').get(0).scrollIntoView({behavior:'smooth',block:'center'});
      return false;
    }
    $('#registerClientError').prop('hidden',true);
  });

  function loadJobs(){
    if(!$('#jobResults').length)return;
    $('#jobCount').text('Searching…');
    $.getJSON('/CareerConnect/actions/search_jobs.php',{
      title:$('#jobSearch').val(),company:$('#companyFilter').val(),skills:$('#skillsFilter').val(),
      location:$('#locationFilter').val()||$('#locationFilterSidebar').val(),
      type:$('#typeFilter').val(),experience:$('#experienceFilter').val(),sort:$('#sortFilter').val(),
      availability:$('#availabilityFilter').val()
    }).done(function(data){
      var html='';
      $('#jobCount').text(data.jobs.length+' '+(data.jobs.length===1?'role':'roles'));
      if(!data.jobs.length)html='<div class="job-results-empty"><strong>No jobs match these filters.</strong><button id="resetEmptyFilters" type="button">Clear filters</button></div>';
      $.each(data.jobs,function(_,job){
        var initial=job.company_name ? job.company_name.charAt(0) : 'C';
        var today=new Date(),todayKey=today.getFullYear()+'-'+String(today.getMonth()+1).padStart(2,'0')+'-'+String(today.getDate()).padStart(2,'0');
        var canApply=job.status==='Open'&&job.deadline>=todayKey;
        var companyMark=job.company_logo?'<img class="result-company-mark" src="/CareerConnect/'+escapeHtml(job.company_logo)+'" alt="">':'<div class="result-company-mark">'+escapeHtml(initial)+'</div>';
        html+='<article class="job-result-card">'+companyMark+'<div class="result-job-info"><div class="result-job-topline"><h3>'+escapeHtml(job.title)+'</h3><span class="result-employment">'+escapeHtml(job.employment_type)+'</span></div><strong class="result-company">'+escapeHtml(job.company_name)+'</strong><div class="result-meta"><span><i>⌖</i>'+escapeHtml(job.location||'Location not specified')+'</span><span><i>◷</i>'+escapeHtml(job.experience_level||'Experience flexible')+'</span><span><i>＄</i>'+escapeHtml(job.salary_range||'Salary not disclosed')+'</span></div><p class="result-description">'+escapeHtml(job.skills||job.qualification||'Not specified')+'</p><div class="result-card-footer"><span class="result-open '+(canApply?'':'is-closed')+'"><i></i> '+(canApply?'Applications open':'Listing closed')+'</span><div class="result-actions"><a class="result-details" href="/CareerConnect/job_details.php?id='+job.id+'">View details</a>'+(canApply?'<a class="result-apply" href="/CareerConnect/apply_job.php?id='+job.id+'">Apply now <b>→</b></a>':'')+'</div></div></div></article>';
      });
      $('#jobResults').html(html);
    }).fail(function(){ $('#jobCount').text('Unavailable');$('#jobResults').html('<div class="job-results-empty"><strong>Job search is temporarily unavailable.</strong></div>');});
  }
  function escapeHtml(value){return $('<div>').text(value||'').html();}
  var timer;
  $('#jobSearch,#companyFilter,#skillsFilter,#locationFilter,#locationFilterSidebar,#typeFilter,#experienceFilter,#sortFilter,#availabilityFilter').on('input change',function(){
    if(this.id==='locationFilter')$('#locationFilterSidebar').val('');
    if(this.id==='locationFilterSidebar')$('#locationFilter').val('');
    clearTimeout(timer);timer=setTimeout(loadJobs,180);
  });
  $('#jobSearchForm').on('submit',function(event){event.preventDefault();loadJobs();});
  $(document).on('click','#clearJobFilters,#resetEmptyFilters',function(){
    $('#jobSearch,#companyFilter,#skillsFilter,#locationFilter,#locationFilterSidebar').val('');
    $('#typeFilter,#experienceFilter').val('');
    $('#availabilityFilter').val('available');
    $('#sortFilter').val('recent');
    loadJobs();
  });
  $(document).on('click','.manage-job-cancel',function(){
    var details=this.closest('details'),form=details&&details.querySelector('.manage-job-form');
    if(form)form.reset();
    if(details)details.open=false;
  });
  loadJobs();

  $('#applicationForm').on('submit',function(event){
    event.preventDefault();
    var form=this,$form=$(this),message=$('#applicationMessage');
    var file=form.resume.files[0];
    if(file){
      if(file.type!=='application/pdf'){message.removeClass('success').addClass('error').text('Only PDF resumes are accepted.').show();return;}
      if(file.size>2*1024*1024){message.removeClass('success').addClass('error').text('Resume must be 2 MB or smaller.').show();return;}
    }
    $.ajax({url:$form.attr('action'),method:'POST',data:new FormData(form),processData:false,contentType:false,dataType:'json'}).done(function(data){
      message.removeClass('error').addClass('success').html('Application submitted successfully.<br>Reference: <strong>'+escapeHtml(data.reference)+'</strong>').show();
      $form.hide();
    }).fail(function(xhr){var data=xhr.responseJSON;message.removeClass('success').addClass('error').text(data&&data.message?data.message:(xhr.responseText||'Application could not be submitted.')).show();});
  });
})(jQuery);
