document.addEventListener('DOMContentLoaded', function(){
    const apiClients = '../php/clients.php';
    const apiInteractions = '../php/interactions.php';

    const clientesBody = document.getElementById('clientes-body');
    const search = document.getElementById('clientes-search');
    const btnNuevo = document.getElementById('btn-nuevo-cliente');

    const modalCliente = document.getElementById('modal-cliente');
    const formCliente = document.getElementById('form-cliente');
    const closeModalCliente = document.getElementById('close-modal-cliente');

    const modalDetalle = document.getElementById('modal-detalle');
    const closeModalDetalle = document.getElementById('close-modal-detalle');
    const interList = document.getElementById('interacciones-list');
    const formInter = document.getElementById('form-interaccion');

    function openModal(m){ m.style.display = 'block'; }
    function closeModal(m){ m.style.display = 'none'; }

    async function loadClients(q=''){
        const res = await fetch(apiClients);
        const data = await res.json();
        const filtered = data.filter(c => (c.nombre + ' ' + (c.correo||'')).toLowerCase().includes(q.toLowerCase()));
        clientesBody.innerHTML = '';
        filtered.forEach(c => {
            const tr = document.createElement('tr');
            tr.innerHTML = `<td>${c.id}</td><td>${escapeHtml(c.nombre)}</td><td>${escapeHtml(c.empresa||'')}</td><td>${escapeHtml(c.correo)}</td><td>${escapeHtml(c.telefono||'')}</td><td>${c.estado}</td>
                <td style="white-space:nowrap;"><button class="btn-2" data-id="${c.id}" data-action="detalle">Detalle</button> <button class="btn-2" data-id="${c.id}" data-action="editar">Editar</button> <button class="btn-2" data-id="${c.id}" data-action="borrar">Borrar</button></td>`;
            clientesBody.appendChild(tr);
        });
    }

    function escapeHtml(s){ return (s+'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

    clientesBody.addEventListener('click', async (e)=>{
        const btn = e.target.closest('button'); if(!btn) return;
        const id = btn.dataset.id;
        const action = btn.dataset.action;
        if(action === 'detalle'){
            const res = await fetch(apiClients + '?id=' + id);
            const cliente = await res.json();
            document.getElementById('detalle-nombre').textContent = cliente.nombre + ' ('+cliente.id+')';
            document.getElementById('detalle-info').innerHTML = `<strong>Empresa:</strong> ${escapeHtml(cliente.empresa||'')}<br><strong>Correo:</strong> ${escapeHtml(cliente.correo)}<br><strong>Tel:</strong> ${escapeHtml(cliente.telefono||'')}<br><strong>Estado:</strong> ${escapeHtml(cliente.estado)}`;
            document.getElementById('inter-cliente-id').value = cliente.id;
            openModal(modalDetalle);
            loadInteractions(cliente.id);
        } else if(action === 'editar'){
            const res = await fetch(apiClients + '?id=' + id);
            const cliente = await res.json();
            document.getElementById('cliente-id').value = cliente.id;
            document.getElementById('cliente-nombre').value = cliente.nombre;
            document.getElementById('cliente-empresa').value = cliente.empresa||'';
            document.getElementById('cliente-correo').value = cliente.correo;
            document.getElementById('cliente-telefono').value = cliente.telefono||'';
            document.getElementById('cliente-estado').value = cliente.estado;
            document.getElementById('modal-cliente-title').textContent = 'Editar Cliente';
            openModal(modalCliente);
        } else if(action === 'borrar'){
            if(!confirm('Confirmar borrado de cliente ID '+id+' ?')) return;
            await fetch(apiClients, { method:'DELETE', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: 'id='+encodeURIComponent(id) });
            loadClients(search.value);
        }
    });

    btnNuevo.addEventListener('click', ()=>{
        document.getElementById('cliente-id').value = '';
        formCliente.reset();
        document.getElementById('modal-cliente-title').textContent = 'Nuevo Cliente';
        openModal(modalCliente);
    });
    closeModalCliente.addEventListener('click', ()=>closeModal(modalCliente));
    document.getElementById('cancel-cliente').addEventListener('click', ()=>closeModal(modalCliente));
    closeModalDetalle.addEventListener('click', ()=>closeModal(modalDetalle));
    document.getElementById('cancel-inter').addEventListener('click', ()=>closeModal(modalDetalle));

    formCliente.addEventListener('submit', async (e)=>{
        e.preventDefault();
        const id = document.getElementById('cliente-id').value;
        const payload = {
            nombre: document.getElementById('cliente-nombre').value,
            empresa: document.getElementById('cliente-empresa').value,
            correo: document.getElementById('cliente-correo').value,
            telefono: document.getElementById('cliente-telefono').value,
            estado: document.getElementById('cliente-estado').value
        };
        if(id){ payload.id = id; await fetch(apiClients, { method:'PUT', headers:{'Content-Type':'application/json'}, body: JSON.stringify(payload) }); }
        else { await fetch(apiClients, { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(payload) }); }
        closeModal(modalCliente);
        loadClients(search.value);
    });

    async function loadInteractions(clienteId){
        interList.innerHTML = 'Cargando...';
        const res = await fetch(apiInteractions + '?cliente_id=' + clienteId);
        const rows = await res.json();
        if(!rows || rows.length === 0) interList.innerHTML = '<em>No hay interacciones.</em>';
        else interList.innerHTML = rows.map(r=>`<div style="border-bottom:1px solid #eee;padding:6px 0;"><strong>${escapeHtml(r.tipo)}</strong> — ${escapeHtml(r.nota)}<div style="font-size:0.8rem;color:#666;">${escapeHtml(r.creado_por||'')}, ${r.creado_en}</div></div>`).join('');
    }

    formInter.addEventListener('submit', async (e)=>{
        e.preventDefault();
        const cliente_id = document.getElementById('inter-cliente-id').value;
        const tipo = document.getElementById('inter-tipo').value || 'nota';
        const nota = document.getElementById('inter-nota').value;
        const payload = { cliente_id, tipo, nota, creado_por: 'admin' };
        await fetch(apiInteractions, { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(payload) });
        document.getElementById('inter-nota').value = '';
        document.getElementById('inter-tipo').value = '';
        loadInteractions(cliente_id);
        loadClients(search.value);
    });

    search.addEventListener('input', ()=> loadClients(search.value));

    // carga inicial
    loadClients('');

    // Sidebar navigation (si existe)
    const menuLinks = document.querySelectorAll('.menu-link');
    menuLinks.forEach(link => {
        link.addEventListener('click', (ev) => {
            ev.preventDefault();
            const target = link.dataset.target;
            const el = document.getElementById(target);
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            menuLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
        });
    });
});
