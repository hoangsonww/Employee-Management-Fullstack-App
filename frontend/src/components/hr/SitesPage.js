import React, { useEffect, useState } from 'react';
import { Box, Button, Dialog, DialogActions, DialogContent, DialogTitle, Table, TableBody, TableCell, TableHead, TableRow, TextField, Typography } from '@mui/material';
import { hrApi } from '../../services/hrApi';
import { getRole } from '../../services/authService';
import { notifyError, notifySuccess } from '../../utils/toast';

const SitesPage = () => {
  const [rows, setRows] = useState([]);
  const [open, setOpen] = useState(false);
  const [form, setForm] = useState({ code: '', name: '', address: '' });
  const canEdit = ['ADMIN', 'HR'].includes(getRole());

  const load = () => hrApi.sites().then(setRows).catch(err => notifyError(err.message));

  useEffect(() => {
    load();
  }, []);

  const handleSave = async () => {
    try {
      await hrApi.createSite(form);
      notifySuccess('Site created');
      setOpen(false);
      setForm({ code: '', name: '', address: '' });
      load();
    } catch (err) {
      notifyError(err.message);
    }
  };

  return (
    <Box>
      <Typography variant="h4" mb={2}>
        Sites
      </Typography>
      {canEdit && (
        <Button variant="contained" sx={{ mb: 2 }} onClick={() => setOpen(true)}>
          Create site
        </Button>
      )}
      <Table size="small">
        <TableHead>
          <TableRow>
            <TableCell>Code</TableCell>
            <TableCell>Name</TableCell>
            <TableCell>Address</TableCell>
          </TableRow>
        </TableHead>
        <TableBody>
          {rows.map(s => (
            <TableRow key={s.id}>
              <TableCell>{s.code}</TableCell>
              <TableCell>{s.name}</TableCell>
              <TableCell>{s.address}</TableCell>
            </TableRow>
          ))}
        </TableBody>
      </Table>

      <Dialog open={open} onClose={() => setOpen(false)}>
        <DialogTitle>Create site</DialogTitle>
        <DialogContent>
          <TextField fullWidth margin="dense" label="Code" value={form.code} onChange={e => setForm({ ...form, code: e.target.value })} />
          <TextField fullWidth margin="dense" label="Name" value={form.name} onChange={e => setForm({ ...form, name: e.target.value })} />
          <TextField fullWidth margin="dense" label="Address" value={form.address} onChange={e => setForm({ ...form, address: e.target.value })} />
        </DialogContent>
        <DialogActions>
          <Button onClick={() => setOpen(false)}>Cancel</Button>
          <Button variant="contained" onClick={handleSave}>
            Save
          </Button>
        </DialogActions>
      </Dialog>
    </Box>
  );
};

export default SitesPage;