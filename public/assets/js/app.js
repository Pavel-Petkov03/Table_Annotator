document.addEventListener('dblclick', (event) => {
  const cell = event.target.closest('td[data-row][data-col]');
  if (!cell) return;
  const note = prompt('Annotation for this cell:');
  if (!note) return;
  const params = new URLSearchParams(window.location.search);
  const form = document.createElement('form');
  form.method = 'POST'; form.action = '/annotations';
  form.innerHTML = `<input name="table_id" value="${params.get('id')}"><input name="row_id" value="${cell.dataset.row}"><input name="column_id" value="${cell.dataset.col}"><input name="note" value="${note.replaceAll('"','&quot;')}">`;
  document.body.appendChild(form); form.submit();
});
