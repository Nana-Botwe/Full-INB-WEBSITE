// INB SCHOOL SYSTEM — Admin repeater (add / remove content rows)
function inbRenumber(wrap) {
  wrap.querySelectorAll(':scope > .repeater-item .item-num').forEach(function (n, i) { n.textContent = i + 1; });
}
document.addEventListener('click', function (e) {
  var add = e.target.closest('.add-row');
  if (add) {
    var rep = add.closest('.repeater');
    var wrap = rep.querySelector('.repeater-items');
    var tpl = rep.querySelector('template');
    wrap.appendChild(tpl.content.cloneNode(true));
    inbRenumber(wrap);
    wrap.lastElementChild.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
  var rm = e.target.closest('.remove-btn');
  if (rm) {
    var item = rm.closest('.repeater-item');
    var wrap2 = item.parentElement;
    item.remove();
    inbRenumber(wrap2);
  }
});
