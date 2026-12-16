import React, { useEffect } from 'react';
import { BrowserRouter as Router, Navigate, Routes, Route, useLocation } from 'react-router-dom';
import { Container, CssBaseline, ThemeProvider } from '@mui/material';
import { ToastContainer } from 'react-toastify';
import 'react-toastify/dist/ReactToastify.css';
import theme from './theme';
import HrDashboard from './components/hr/HrDashboard';
import EmployeesPage from './components/hr/EmployeesPage';
import SitesPage from './components/hr/SitesPage';
import ShiftsPage from './components/hr/ShiftsPage';
import TransportPage from './components/hr/TransportPage';
import RosterPage from './components/hr/RosterPage';
import RosterExportPage from './components/hr/RosterExportPage';
import Navbar from './components/Navbar';
import Profile from './components/Profile';
import Login from './components/Login';
import Register from './components/Register';
import ResetPassword from './components/ResetPassword';
import VerifyUsername from './components/VerifyUsername';
import NotFoundPage from './components/NotFoundPage';
import ProtectedRoute from './components/ProtectedRoute';

const AppContent = () => {
  const location = useLocation();
  const isAuthPage = ['/login', '/register', '/verify-username', '/reset-password'].includes(location.pathname);

  useEffect(() => {
    window.scrollTo({ top: 0, left: 0, behavior: 'auto' });
  }, [location.pathname]);

  return (
    <>
      {!isAuthPage && <Navbar />}
      <Container
        maxWidth={isAuthPage ? false : 'xl'}
        disableGutters={isAuthPage}
        sx={{
          mt: isAuthPage ? 0 : { xs: 2, md: 4 },
          mb: isAuthPage ? 0 : { xs: 3, md: 4 },
          px: isAuthPage ? 0 : { xs: 2, sm: 3 },
        }}
      >
        <Routes>
          <Route path="/" element={<Navigate to="/login" replace />} />
          <Route
            path="/dashboard"
            element={
              <ProtectedRoute>
                <HrDashboard />
              </ProtectedRoute>
            }
          />
          <Route
            path="/employees"
            element={
              <ProtectedRoute>
                <EmployeesPage />
              </ProtectedRoute>
            }
          />
          <Route
            path="/sites"
            element={
              <ProtectedRoute>
                <SitesPage />
              </ProtectedRoute>
            }
          />
          <Route
            path="/shifts"
            element={
              <ProtectedRoute>
                <ShiftsPage />
              </ProtectedRoute>
            }
          />
          <Route
            path="/transport"
            element={
              <ProtectedRoute>
                <TransportPage />
              </ProtectedRoute>
            }
          />
          <Route
            path="/roster"
            element={
              <ProtectedRoute>
                <RosterPage />
              </ProtectedRoute>
            }
          />
          <Route
            path="/roster-export"
            element={
              <ProtectedRoute>
                <RosterExportPage />
              </ProtectedRoute>
            }
          />
          <Route path="/verify-username" element={<VerifyUsername />} />
          <Route path="/reset-password" element={<ResetPassword />} />
          <Route
            path="/profile"
            element={
              <ProtectedRoute>
                <Profile />
              </ProtectedRoute>
            }
          />
          <Route path="/login" element={<Login />} />
          <Route path="/register" element={<Register />} />
          <Route path="*" element={<NotFoundPage />} />
        </Routes>
      </Container>
    </>
  );
};

const App = () => {
  return (
    <ThemeProvider theme={theme}>
      <CssBaseline />
      <Router>
        <AppContent />
      </Router>
      <ToastContainer
        position="bottom-center"
        autoClose={4500}
        newestOnTop
        closeOnClick
        pauseOnFocusLoss
        draggable
        pauseOnHover
        theme="colored"
        style={{ zIndex: 20000 }}
      />
    </ThemeProvider>
  );
};

export default App;