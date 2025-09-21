fetch('navbar.html')
  .then(response => response.text())
  .then(data => {
    document.getElementById('navbar-placeholder').innerHTML = data;
    const script = document.createElement('script');
    script.src = 'navbar.js';
    document.body.appendChild(script);
  });


