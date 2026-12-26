// Funciones y componentes que usan varias páginas.
export const pesos = (valor) => `$${valor.toLocaleString('es-CO')}`;

// AAAA-MM-DD a DD/MM/AAAA. No usa Date para evitar cambios de día por zona horaria.
export const fecha = (texto) => texto.split('-').reverse().join('/');

// Fecha de hoy en Colombia, como AAAA-MM-DD. Solo propone el valor del formulario: el API la valida.
export const hoy = () => new Intl.DateTimeFormat('en-CA', { timeZone: 'America/Bogota' }).format(new Date());

const NOMBRES = { al_dia: 'Al día', en_mora: 'En mora', terminado: 'Terminado',
  pagada: 'Pagada', vencida: 'Vencida', parcial: 'Parcial', pendiente: 'Pendiente' };

export function Estado({ valor }) {
  return <span className={`etiqueta ${valor}`}>{NOMBRES[valor]}</span>;
}

export function Mensaje({ tipo = 'error', children }) {
  return children ? <p className={`mensaje ${tipo}`} role="alert">{children}</p> : null;
}
