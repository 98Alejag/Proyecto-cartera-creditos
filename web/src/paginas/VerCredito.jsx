import { useEffect, useState } from 'react';
import { Link, useLocation, useParams } from 'react-router-dom';
import { verCredito } from '../api';
import { Estado, fecha, Mensaje, pesos } from '../comunes';

export default function VerCredito() {
  const { id } = useParams();
  const { state } = useLocation();
  const [credito, setCredito] = useState(null);
  const [error, setError] = useState('');

  useEffect(() => {
    verCredito(id).then(setCredito).catch((e) => setError(e.message));
  }, [id]);

  if (!credito) return <><h1>Crédito {id}</h1><Mensaje>{error}</Mensaje></>;

  return (
    <>
      <h1>Crédito {credito.id}</h1>
      <Mensaje tipo="ok">{state?.creado && 'Crédito creado con su plan de cuotas.'}</Mensaje>
      <dl>
        <div><dt>Cliente</dt><dd>{credito.nombre}</dd></div>
        <div><dt>Cédula</dt><dd>{credito.cedula}</dd></div>
        <div><dt>Celular</dt><dd>{credito.equipo}</dd></div>
        <div><dt>Valor del equipo</dt><dd>{pesos(credito.valor_equipo)}</dd></div>
        <div><dt>Cuota inicial</dt><dd>{pesos(credito.cuota_inicial)}</dd></div>
        <div><dt>Total a pagar</dt><dd>{pesos(credito.total_a_pagar)}</dd></div>
        <div><dt>Saldo</dt><dd>{pesos(credito.saldo)}</dd></div>
        <div><dt>Estado</dt><dd><Estado valor={credito.estado} /></dd></div>
      </dl>
      {credito.saldo > 0 && (
        <Link className="boton" to="/pagar" state={{ cedula: credito.cedula, id: credito.id }}>Registrar pago</Link>
      )}

      <h2>Plan de cuotas</h2>
      <div className="tabla">
        <table>
          <thead><tr><th>Cuota</th><th>Vence</th><th>Valor</th><th>Pagado</th><th>Estado</th></tr></thead>
          <tbody>
            {credito.cuotas.map((c) => (
              <tr key={c.numero}>
                <td>{c.numero}</td>
                <td>{fecha(c.fecha_vencimiento)}</td>
                <td>{pesos(c.valor)}</td>
                <td>{pesos(c.valor_pagado)}</td>
                <td><Estado valor={c.estado} /></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <h2>Pagos recibidos</h2>
      {credito.pagos.length === 0 ? <p>Todavía no hay pagos.</p> : (
        <div className="tabla">
          <table>
            <thead><tr><th>Fecha</th><th>Referencia</th><th>Monto</th></tr></thead>
            <tbody>
              {credito.pagos.map((p) => (
                <tr key={p.id}>
                  <td>{fecha(p.fecha_pago)}</td>
                  <td>{p.referencia}</td>
                  <td>{pesos(p.monto)}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </>
  );
}
