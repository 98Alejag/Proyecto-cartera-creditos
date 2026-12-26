import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { crearCredito } from '../api';
import { hoy, Mensaje } from '../comunes';

export default function CrearCredito() {
  const [error, setError] = useState('');
  const [enviando, setEnviando] = useState(false);
  const navegar = useNavigate();

  async function guardar(evento) {
    evento.preventDefault();
    const datos = Object.fromEntries(new FormData(evento.target));
    setEnviando(true);
    setError('');
    try {
      const credito = await crearCredito({
        ...datos,
        valor_equipo: Number(datos.valor_equipo),
        cuota_inicial: Number(datos.cuota_inicial),
        numero_cuotas: Number(datos.numero_cuotas),
      });
      navegar(`/creditos/${credito.id}`, { state: { creado: true } });
    } catch (e) {
      setError(e.message);
      setEnviando(false);
    }
  }

  return (
    <>
      <h1>Crear crédito</h1>
      <Mensaje>{error}</Mensaje>
      <form className="campos" onSubmit={guardar}>
        <label>Cédula <input name="cedula" inputMode="numeric" required /></label>
        <label>Nombre <input name="nombre" maxLength="120" required /></label>
        <label>Celular (marca y modelo) <input name="equipo" maxLength="80" required /></label>
        <label>Valor del equipo <input name="valor_equipo" type="number" required /></label>
        <label>Cuota inicial <input name="cuota_inicial" type="number" required /></label>
        <label>Número de cuotas <input name="numero_cuotas" type="number" min="1" max="12" required /></label>
        <label>Fecha de inicio <input name="fecha_inicio" type="date" defaultValue={hoy()} required /></label>
        <button disabled={enviando}>Guardar</button>
      </form>
    </>
  );
}
