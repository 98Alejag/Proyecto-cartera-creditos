import { useEffect, useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { listarActivos, registrarPago } from '../api';
import { Estado, hoy, Mensaje, pesos } from '../comunes';

export default function RegistrarPago() {
  const { state } = useLocation(); // cédula y crédito, si se llega con el enlace "Pagar"
  const [creditos, setCreditos] = useState([]);
  const [elegido, setElegido] = useState(state?.id ?? null);
  const [resultado, setResultado] = useState(null);
  const [error, setError] = useState('');
  const [enviando, setEnviando] = useState(false);

  // Muestra los créditos con saldo de una cédula. Si solo hay uno, queda elegido.
  async function cargar(cedula, id = null) {
    const activos = await listarActivos(cedula);
    setCreditos(activos);
    setElegido(activos.length === 1 ? activos[0].id : id);
    return activos.length;
  }

  useEffect(() => {
    if (state?.cedula) cargar(state.cedula, state.id).catch((e) => setError(e.message));
  }, [state]);

  function limpiar() {
    setCreditos([]);
    setElegido(null);
    setResultado(null);
    setError('');
  }

  async function buscar(evento) {
    evento.preventDefault();
    const cedula = new FormData(evento.target).get('cedula').trim();
    limpiar();
    try {
      if (await cargar(cedula) === 0) setError('Esa cédula no tiene créditos con saldo.');
    } catch (e) {
      setError(e.message);
    }
  }

  async function pagar(evento) {
    evento.preventDefault();
    const formulario = evento.target;
    const datos = Object.fromEntries(new FormData(formulario));
    const cedula = creditos.find((c) => c.id === elegido).cedula;
    setEnviando(true); // evita el doble clic
    setError('');
    setResultado(null);
    try {
      const respuesta = await registrarPago(elegido, {
        monto: Number(datos.monto), fecha_pago: datos.fecha_pago, referencia: datos.referencia,
      });
      setResultado({ ...respuesta, creditoId: elegido });
      formulario.reset();
      await cargar(cedula, elegido); // trae los saldos nuevos del API
    } catch (e) {
      setError(e.message);
    } finally {
      setEnviando(false);
    }
  }

  return (
    <>
      <h1>Registrar pago</h1>
      <form onSubmit={buscar}>
        <label>
          Cédula del cliente
          <input name="cedula" inputMode="numeric" defaultValue={state?.cedula} onChange={limpiar} required />
        </label>
        <button>Buscar</button>
      </form>
      <Mensaje>{error}</Mensaje>

      {resultado && (
        <section className="resultado" role="status">
          <h2>{resultado.duplicado ? 'Esa referencia ya estaba registrada. No se guardó otro pago.' : 'Pago registrado'}</h2>
          <p>El pago {resultado.pago.referencia} de {pesos(resultado.pago.monto)} se aplicó así:</p>
          <ul>
            {resultado.aplicado_a.map((a) => (
              <li key={a.cuota}>
                Cuota {a.cuota}: {pesos(a.valor_aplicado)}. Saldo de la cuota: {pesos(a.saldo_cuota)}.
              </li>
            ))}
          </ul>
          <p>Saldo del crédito: {pesos(resultado.saldo)}. <Link to={`/creditos/${resultado.creditoId}`}>Ver el plan de cuotas</Link></p>
        </section>
      )}

      {creditos.length > 0 && (
        <form className="campos" onSubmit={pagar}>
          <fieldset>
            <legend>Elige el crédito</legend>
            <div className="opciones">
              {creditos.map((c) => (
                <label key={c.id} className="opcion">
                  <input type="radio" name="credito" required
                    checked={elegido === c.id} onChange={() => setElegido(c.id)} />
                  <strong>{c.equipo}</strong>
                  <span>Crédito {c.id} de {c.nombre}. Saldo {pesos(c.saldo)}.</span>
                  <Estado valor={c.estado} />
                </label>
              ))}
            </div>
          </fieldset>
          <label>Monto <input name="monto" type="number" required /></label>
          <label>Fecha del pago <input name="fecha_pago" type="date" defaultValue={hoy()} max={hoy()} required /></label>
          <label>Referencia <input name="referencia" maxLength="60" required /></label>
          <button disabled={enviando}>Registrar pago</button>
        </form>
      )}
    </>
  );
}
