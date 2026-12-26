import { createRoot } from 'react-dom/client';
import { BrowserRouter, NavLink, Route, Routes } from 'react-router-dom';
import '@fontsource-variable/figtree';
import './estilos.css';
import ListaCreditos from './paginas/ListaCreditos';
import CrearCredito from './paginas/CrearCredito';
import VerCredito from './paginas/VerCredito';
import RegistrarPago from './paginas/RegistrarPago';

createRoot(document.getElementById('root')).render(
  <BrowserRouter>
    <header>
      <strong className="marca">Cartera de créditos</strong>
      <nav>
        <NavLink to="/" end>Créditos</NavLink>
        <NavLink to="/crear">Crear crédito</NavLink>
        <NavLink to="/pagar">Registrar pago</NavLink>
      </nav>
    </header>
    <main>
      <Routes>
        <Route path="/" element={<ListaCreditos />} />
        <Route path="/crear" element={<CrearCredito />} />
        <Route path="/creditos/:id" element={<VerCredito />} />
        <Route path="/pagar" element={<RegistrarPago />} />
        <Route path="*" element={<h1>Página no encontrada</h1>} />
      </Routes>
    </main>
  </BrowserRouter>,
);
