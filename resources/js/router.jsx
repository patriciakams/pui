import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import Layout from './components/Layout';
import ProtectedRoute from './components/ProtectedRoute';
import Login from './pages/Login';
import Register from './pages/Register';
import Dashboard from './pages/Dashboard';
import Publications from './pages/Publications';
import PublicationDetails from './pages/PublicationDetails';
import CreatePublication from './pages/CreatePublication';
import EditPublication from './pages/EditPublication';
import Profile from './pages/Profile';
import Notifications from './pages/Notifications';
import Administration from './pages/Administration';
import OfficialDatabase from './pages/OfficialDatabase';
import NotFound from './pages/NotFound';

export default function Router() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/login" element={<Login />} />
        <Route path="/register" element={<Register />} />

        <Route path="/" element={<ProtectedRoute><Layout /></ProtectedRoute>}>
          <Route index element={<Dashboard />} />
          <Route path="publications" element={<Publications />} />
          <Route path="publications/create" element={<CreatePublication />} />
          <Route path="publications/:id" element={<PublicationDetails />} />
          <Route path="publications/:id/edit" element={<EditPublication />} />
          <Route path="profile" element={<Profile />} />
          <Route path="notifications" element={<Notifications />} />
          <Route path="administration" element={<Administration />} />
          <Route path="official-database" element={<OfficialDatabase />} />
          <Route path="*" element={<NotFound />} />
        </Route>

        <Route path="*" element={<Navigate to="/login" replace />} />
      </Routes>
    </BrowserRouter>
  );
}
