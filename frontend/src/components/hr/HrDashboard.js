import React, { useEffect, useState } from 'react';
import { Box, Card, CardContent, Grid, Typography, MenuItem, TextField, Stack, Button } from '@mui/material';
import { Link } from 'react-router-dom';
import { hrApi } from '../../services/hrApi';
import { getRole } from '../../services/authService';
import LoadingOverlay from '../LoadingOverlay';

const HrDashboard = () => {
  const [data, setData] = useState(null);
  const [sites, setSites] = useState([]);
  const [siteId, setSiteId] = useState('');
  const [loading, setLoading] = useState(true);
  const role = getRole();

  const canPickSite = ['ADMIN', 'HR', 'MANAGER'].includes(role);

  useEffect(() => {
    hrApi.sites().then(setSites).catch(() => setSites([]));
  }, []);

  useEffect(() => {
    setLoading(true);
    hrApi
      .dashboard(siteId || undefined)
      .then(setData)
      .catch(() => setData(null))
      .finally(() => setLoading(false));
  }, [siteId]);

  if (loading && !data) {
    return <LoadingOverlay open message="Loading dashboard…" />;
  }

  const c = data?.counts || {};

  return (
    <Box>
      <Stack direction={{ xs: 'column', sm: 'row' }} justifyContent="space-between" alignItems="center" mb={3} spacing={2}>
        <Typography variant="h4" component="h1">
          HR Dashboard
        </Typography>
        {canPickSite && (
          <TextField select size="small" label="Site" value={siteId} onChange={e => setSiteId(e.target.value)} sx={{ minWidth: 220 }}>
            <MenuItem value="">All sites</MenuItem>
            {sites.map(s => (
              <MenuItem key={s.id} value={String(s.id)}>
                {s.name}
              </MenuItem>
            ))}
          </TextField>
        )}
      </Stack>

      <Grid container spacing={2} mb={3}>
        {[
          ['Active employees', c.employees],
          ['Sites', c.sites],
          ['Working today', c.working_today],
          ['Company transport today', c.company_transport_today],
        ].map(([label, value]) => (
          <Grid item xs={12} sm={6} md={3} key={label}>
            <Card>
              <CardContent>
                <Typography color="text.secondary" variant="body2">
                  {label}
                </Typography>
                <Typography variant="h4">{value ?? '—'}</Typography>
              </CardContent>
            </Card>
          </Grid>
        ))}
      </Grid>

      <Grid container spacing={2}>
        <Grid item xs={12} md={6}>
          <Card>
            <CardContent>
              <Typography variant="h6" gutterBottom>
                Shifts today
              </Typography>
              {(data?.shifts_today || []).length === 0 && <Typography color="text.secondary">No shifts rostered for today.</Typography>}
              {(data?.shifts_today || []).map((row, i) => (
                <Typography key={i} variant="body2">
                  {row.site_name}: {row.shift_name} ({row.headcount} people, {row.transport_riders} on company transport)
                  {row.is_currently_on ? ' · ON NOW' : ''}
                </Typography>
              ))}
            </CardContent>
          </Card>
        </Grid>
        <Grid item xs={12} md={6}>
          <Card>
            <CardContent>
              <Typography variant="h6" gutterBottom>
                Quick links
              </Typography>
              <Stack spacing={1}>
                <Button component={Link} to="/employees" variant="outlined">
                  Employees
                </Button>
                <Button component={Link} to="/sites" variant="outlined">
                  Sites
                </Button>
                <Button component={Link} to="/shifts" variant="outlined">
                  Shifts & crews
                </Button>
                <Button component={Link} to="/transport" variant="outlined">
                  Transport
                </Button>
                <Button component={Link} to="/roster" variant="outlined">
                  Roster
                </Button>
                <Button component={Link} to="/roster-export" variant="contained">
                  Export roster
                </Button>
              </Stack>
              {(c.employees_without_site > 0 || c.employees_without_crew > 0) && (
                <Typography sx={{ mt: 2 }} color="warning.main" variant="body2">
                  HR attention: {c.employees_without_site} without site, {c.employees_without_crew} without crew.
                </Typography>
              )}
            </CardContent>
          </Card>
        </Grid>
      </Grid>
    </Box>
  );
};

export default HrDashboard;