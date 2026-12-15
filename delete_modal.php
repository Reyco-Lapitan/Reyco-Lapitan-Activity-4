<div class="modal fade" id="delModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="post" action="delete.php">
      <div class="modal-header"><h2 class="modal-title h5">Delete Pokémon?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
      <div class="modal-body">Buburahin si <strong id="delName"></strong> sa listahan. Hindi na ito mababalik.</div>
      <div class="modal-footer">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="delId">
        <input type="hidden" name="back" value="<?= e($back ?? 'index.php') ?>">
        <button type="button" class="btn btn-ink" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-poke">Delete</button>
      </div>
    </form>
  </div>
</div>
<script>
document.getElementById('delModal').addEventListener('show.bs.modal', function (ev) {
  document.getElementById('delId').value = ev.relatedTarget.dataset.id;
  document.getElementById('delName').textContent = ev.relatedTarget.dataset.name;
});
</script>
