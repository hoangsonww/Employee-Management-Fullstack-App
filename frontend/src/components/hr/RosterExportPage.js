import React, { useEffect, useState } from 'react';
import { Box, Button, MenuItem, Stack, TextField, Typography } from '@mui/material';
import { hrApi } from '../../services/hrApi';
import { getRole } from '../../services/authService';
import { notifyError, notifySuccess } from '../../utils/toast';

const RosterExportPage = () => {
  const today = new Date().toISOString().slice(0, 10);
  const end = new Date();
  end.setDate(end.getDate() + 30);
  const [from, setFrom] = useState(today);
  const [to, setTo] = useState(end.toISOString().slice(0, 10));
  const [format, setFormat] = useState('pdf');
  const [siteId, setSiteId] = useState('');
  const [sites, setSites] = useState([]);
  const [loading, setLoading] = useState(false);
  const canPickSite = ['ADMIN', 'HR', 'MANAGER'].includes(getRole());

  useEffect(() => {
    hrApi.sites().then(setSites);
  }, []);

  const handleExport = async () => {
    setLoading(true);
    try {
      await hrApi.exportRoster(from, to, format, siteId || undefined);
      notifySuccess('Download started');
    } catch (err) {
      notifyError(err.message);
    } finally {
      setLoading(false);
    }
  };

  return (
    <Box maxWidth={480}>
      <Typography variant="h4" mb={2}>
        Roster export
      </Typography>
      <Typography variant="body2" color="text.secondary" mb={2}>
        Up to 92 days. Supervisors are limited to their own site by the API.
      </Typography>
      <Stack spacing={2}>
        <TextField type="date" label="Start date" InputLabelProps={{ shrink: true }} value={from} onChange={e => setFrom(e.target.value)} />
        <TextField type="date" label="End date" InputLabelProps={{ shrink: true }} value={to} onChange={e => setTo(e.target.value)} />
        {canPickSite && (
          <TextField select label="Site" value={siteId} onChange={e => setSiteId(e.target.value)}>
            <MenuItem value="">All sites</MenuItem>
            {sites.map(s => (
              <MenuItem key={s.id} value={String(s.id)}>
                {s.name}
              </MenuItem>
            ))}
          </TextField>
        )}
        <TextField select label="Format" value={format} onChange={e => setFormat(e.target.value)}>
          <MenuItem value="pdf">PDF</MenuItem>
          <MenuItem value="xlsx">Excel (.xlsx)</MenuItem>
        </TextField>
        <Button variant="contained" disabled={loading} onClick={handleExport}>
          Download
        </Button>
      </Stack>
    </Box>
  );
};

export default RosterExportPage;