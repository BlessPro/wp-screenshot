(function(){
  const form = document.getElementById('wpss-add-form');
  const prevBtn = document.getElementById('wpss-preview-btn');
  const prevImg = document.getElementById('wpss-preview-img');

  if (prevBtn) {
    prevBtn.addEventListener('click', async (e) => {
      e.preventDefault();
      const url = document.getElementById('wpss-url').value.trim();
      const device = document.querySelector('input[name="device"]:checked')?.value || 'desktop';
      const full = document.getElementById('wpss-full').checked;

      if (!url) return alert('Enter a URL first');
      prevBtn.disabled = true; prevBtn.textContent = 'Rendering...';

      try {
        const res = await fetch(WPSS.rest + '/preview', {
          method: 'POST',
          headers: {
            'X-WP-Nonce': WPSS.nonce,
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({ url, device, full })
        });
        const data = await res.json();
        if (!data.ok) throw new Error(data.message || 'Preview failed');
        prevImg.src = data.image;
        prevImg.style.display = 'block';
      } catch (err) {
        alert(err.message || 'Preview error');
      } finally {
        prevBtn.disabled = false; prevBtn.textContent = 'Preview';
      }
    });
  }
})();
