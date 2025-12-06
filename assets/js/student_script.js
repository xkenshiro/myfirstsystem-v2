console.log('student scripts loaded');

document.addEventListener('DOMContentLoaded', function(){
  const enrollForm = document.getElementById('enrollForm');
  if (enrollForm) {
    enrollForm.addEventListener('submit', function(e){
      if (!confirm('Proceed with enrollment?')) e.preventDefault();
    });
  }
});
