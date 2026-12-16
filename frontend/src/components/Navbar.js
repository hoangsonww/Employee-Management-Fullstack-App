import React, { useState } from 'react';
import {
  AppBar,
  Toolbar,
  Typography,
  Button,
  Box,
  IconButton,
  Drawer,
  List,
  ListItem,
  ListItemText,
  Menu,
  MenuItem,
  Divider,
  ListItemIcon,
} from '@mui/material';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import MenuIcon from '@mui/icons-material/Menu';
import KeyboardArrowDownIcon from '@mui/icons-material/KeyboardArrowDown';
import LogoutIcon from '@mui/icons-material/Logout';
import useMediaQuery from '@mui/material/useMediaQuery';
import useAuth from '../hooks/useAuth';
import { clearSession, getRole } from '../services/authService';

const navLinks = [
  { to: '/dashboard', label: 'Dashboard' },
  { to: '/employees', label: 'Employees', roles: ['ADMIN', 'HR', 'MANAGER', 'SUPERVISOR'] },
  { to: '/sites', label: 'Sites', roles: ['ADMIN', 'HR', 'MANAGER', 'SUPERVISOR', 'WORKER'] },
  { to: '/shifts', label: 'Shifts', roles: ['ADMIN', 'HR', 'MANAGER', 'SUPERVISOR'] },
  { to: '/transport', label: 'Transport' },
  { to: '/roster', label: 'Roster' },
  { to: '/roster-export', label: 'Export' },
  { to: '/profile', label: 'Profile' },
];

const Navbar = () => {
  const location = useLocation();
  const currentPath = location.pathname;
  const navigate = useNavigate();
  const [drawerOpen, setDrawerOpen] = useState(false);
  const [accountAnchor, setAccountAnchor] = useState(null);
  const { authenticated: isLoggedIn } = useAuth();
  const role = getRole();
  const isMobile = useMediaQuery('(max-width:1000px)');

  const visibleLinks = navLinks.filter(link => !link.roles || link.roles.includes(role));

  const isActive = path => currentPath === path;

  const handleDrawerToggle = () => setDrawerOpen(!drawerOpen);

  const handleLogout = () => {
    clearSession();
    navigate('/login');
  };

  const accountMenuOpen = Boolean(accountAnchor);
  const handleAccountOpen = event => setAccountAnchor(event.currentTarget);
  const handleAccountClose = () => setAccountAnchor(null);

  const handleMenuLogout = () => {
    handleAccountClose();
    handleLogout();
  };

  const linkButton = (link, onClick) => (
    <Button
      key={link.to}
      color={isActive(link.to) ? 'primary' : 'inherit'}
      component={Link}
      to={link.to}
      onClick={onClick}
      sx={{ fontSize: '1rem', fontWeight: 500, color: isActive(link.to) ? '#ff9800' : 'inherit' }}
    >
      {link.label}
    </Button>
  );

  const drawerContent = (
    <Box sx={{ width: 250, backgroundColor: '#3f51b5', height: '100%', color: 'white' }} role="presentation">
      <List>
        {visibleLinks.map(link => (
          <ListItem button key={link.to} component={Link} to={link.to} selected={isActive(link.to)} onClick={handleDrawerToggle}>
            <ListItemText primary={link.label} sx={{ color: isActive(link.to) ? '#ff9800' : 'white' }} />
          </ListItem>
        ))}
        {isLoggedIn && (
          <ListItem
            button
            onClick={() => {
              handleDrawerToggle();
              handleLogout();
            }}
          >
            <ListItemIcon sx={{ color: 'red', minWidth: 40 }}>
              <LogoutIcon />
            </ListItemIcon>
            <ListItemText primary="Log Out" sx={{ color: 'red' }} />
          </ListItem>
        )}
      </List>
    </Box>
  );

  return (
    <>
      <AppBar position="static" sx={{ background: 'linear-gradient(135deg, #1E3C72 0%, #2A5298 100%)', padding: '0.5rem 0', borderRadius: 0 }}>
        <Toolbar>
          <Typography variant="h6" component={Link} to="/dashboard" sx={{ flexGrow: 1, textDecoration: 'none', color: 'white', fontWeight: 600 }}>
            HR Workforce App
          </Typography>
          {isMobile ? (
            <IconButton color="inherit" edge="start" onClick={handleDrawerToggle}>
              <MenuIcon />
            </IconButton>
          ) : (
            <Box sx={{ display: 'flex', gap: '0.5rem', alignItems: 'center', flexWrap: 'wrap', justifyContent: 'flex-end' }}>
              {visibleLinks.map(link => linkButton(link))}
              {isLoggedIn ? (
                <>
                  <Button onClick={handleAccountOpen} endIcon={<KeyboardArrowDownIcon />} sx={{ color: 'inherit' }}>
                    Account
                  </Button>
                  <Menu anchorEl={accountAnchor} open={accountMenuOpen} onClose={handleAccountClose}>
                    <MenuItem onClick={handleMenuLogout} sx={{ color: 'error.main' }}>
                      <ListItemIcon sx={{ minWidth: 28 }}>
                        <LogoutIcon fontSize="small" sx={{ color: 'error.main' }} />
                      </ListItemIcon>
                      Log out
                    </MenuItem>
                  </Menu>
                </>
              ) : (
                <>
                  <Button component={Link} to="/login" color="inherit">
                    Login
                  </Button>
                  <Button component={Link} to="/register" color="inherit">
                    Register
                  </Button>
                </>
              )}
            </Box>
          )}
        </Toolbar>
      </AppBar>
      <Drawer anchor="left" open={drawerOpen} onClose={handleDrawerToggle}>
        {drawerContent}
      </Drawer>
    </>
  );
};

export default Navbar;