import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { listarCreditos } from '../api';
import { Estado, Mensaje, pesos } from '../comunes';

export default function ListaCreditos() {
  const [cedula, setCedula] = useState(''); // lo último que se buscó
  const [creditos, setCreditos] = useState(null);
  const [error, setError] = useState('');

  // Se ejecuta al abrir la página y cada vez que cambia la búsqueda.
  useEffect(() => {
    let vigente = true; // ignora la respuesta de una búsqueda anterior
    listarCreditos(cedula)
      .then((datos) => { if (vigente) { setCreditos(datos); setError(''); } })
      .catch((e) => { if (vigente) { setCreditos(null); setError(e.message); } });
    return () => { vigente = false; };
  }, [cedula]);

  function buscar(evento) {
    evento.preventDefault();
    setCedula(new FormData(evento.target).get('cedula').trim());
  }

  return (
    <>
      <h1>Créditos</h1>
      <form onSubmit={buscar}>
        <label>Buscar por cédula <input name="cedula" inputMode="numeric" /></label>
        <button>Buscar</button>
      </form>
      <Mensaje>{error}</Mensaje>
      {creditos && (
        <div className="tabla">
          <table>
            <thead>
              <tr><th>Cédula</th><th>Cliente</th><th>Celular</th><th>Saldo</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
              {creditos.map((c) => (
                <tr key={c.id}>
                  <td>{c.cedula}</td>
                  <td>{c.nombre}</td>
                  <td>{c.equipo}</td>
                  <td>{pesos(c.saldo)}</td>
                  <td><Estado valor={c.estado} /></td>
                  <td className="acciones">
                    <Link to={`/creditos/${c.id}`}>Ver</Link>
                    {c.saldo > 0 && <Link to="/pagar" state={{ cedula: c.cedula, id: c.id }}>Pagar</Link>}
                  </td>
                </tr>
              ))}
              {creditos.length === 0 && <tr><td colSpan="6">Sin resultados</td></tr>}
            </tbody>
          </table>
        </div>
      )}
    </>
  );
}
