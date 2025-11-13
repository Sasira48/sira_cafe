</main>
<footer class="text-center p-4 text-sm text-gray-600">
  &copy; SIRA Cafe - <?= date('Y') ?>. Theme: maroon red.
</footer>
<!-- Simple modal quick view script --> 
<script>
function openQuickView(id){ fetch('/SIRA_Cafe/product_quick.php?id='+id).then(r=>r.text()).then(html=>{ const wrapper=document.createElement('div'); wrapper.innerHTML=html; document.body.appendChild(wrapper); }); }
function closeModal(el){ el.closest('.modal')?.remove(); }
</script>
</body>
</html>
