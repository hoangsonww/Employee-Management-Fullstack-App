import React, { useEffect, useState } from 'react';
import { Box, Card, CardContent, MenuItem, TextField, Typography, Chip, Stack } from '@mui/material';
import { hrApi } from '../../services/hrApi';
import { getRole } from '../../services/authService';
import { notifyError } from '../../utils/toast';

const TransportPage = () => {
  const [date, setDate] = useState(new Date().toISOString().slice(0, 10));
  const [sites, setSites] = useState([]);
  const [siteId, setSiteId] = useState('');
  const [data, setData] = useState(null);
  const canPickSite = ['ADMIN', 'HR', 'MANAGER'].includes(getRole());

  useEffect(() => {
    hrApi.sites().then(setSites);
  }, []);

  useEffect(() => {
    hrApi
      .transport(date, siteId || undefined)
      .then(setData)
      .catch(err => notifyError(err.message));
  }, [date, siteId]);

  return (
    <Box>
      <Typography variant="h4" mb={2}>
        Transport arrangement
      </Typography>
      <Stack direction="row" spacing={2} mb={2}>
        <TextField type="date" label="Date" size="small" InputLabelProps={{ shrink: true }} value={date} onChange={e => setDate(e.target.value)} />
        {canPickSite && (
          <TextField select size="small" label="Site" value={siteId} onChange={e => setSiteId(e.target.value)} sx={{ minWidth: 200 }}>
            <MenuItem value="">All sites</MenuItem>
            {sites.map(s => (
              <MenuItem key={s.id} value={String(s.id)}>
                {s.name}
              </MenuItem>
            ))}
          </TextField>
        )}
      </Stack>

      {(data?.sites || []).map(site => (
        <Card key={site.site_id} sx={{ mb: 2 }}>
          <CardContent>
            <Typography variant="h6">{site.site_name}</Typography>
            {site.shifts.length === 0 && <Typography color="text.secondary">No one rostered on this date.</Typography>}
            {site.shifts.map(shift => (
              <Box key={shift.shift_type_id} mt={2}>
                <Stack direction="row" spacing={1} alignItems="center">
                  <Typography fontWeight="bold">
                    {shift.shift_name} ({shift.shift_hours})
                  </Typography>
                  {shift.is_currently_on && <Chip size="small" color="success" label="On now" />}
                </Stack>
                <Typography variant="body2" color="text.secondary">
                  Company transport
                </Typography>
                {(shift.company_transport_riders || []).map(r => (
                  <Typography key={r.employee_id} variant="body2">
                    {r.employee_no} {r.name} · {r.transport_mode} · {r.phone}
                  </Typography>
                ))}
                <Typography variant="body2" color="text.secondary" mt={1}>
                  Own transport
                </Typography>
                {(shift.own_transport || []).map(r => (
                  <Typography key={r.employee_id} variant="body2">
                    {r.employee_no} {r.name}
                  </Typography>
                ))}
              </Box>
            ))}
          </CardContent>
        </Card>
      ))}
    </Box>
  );
};

export default TransportPage;