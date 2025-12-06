// lightweight admin interactions
document.addEventListener('click', function(e){
  if (e.target.matches('.btn.small.danger') || e.target.matches('a.danger')) {
    if (!confirm('Are you sure?')) e.preventDefault();
  }
});
