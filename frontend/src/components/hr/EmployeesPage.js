import React, { useEffect, useState } from 'react';
import {
  Box,
  Button,
  Dialog,
  DialogActions,
  DialogContent,
  DialogTitle,
  MenuItem,
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableRow,
  TextField,
  Typography,
} from '@mui/material';
import { hrApi } from '../../services/hrApi';
import { getRole } from '../../services/authService';
import { notifyError, notifySuccess } from '../../utils/toast';

const emptyForm = {
  employee_no: '',
  first_name: '',
  last_name: '',
  phone: '',
  home_site_id: '',
  transport_mode: 'NONE',
  status: 'ACTIVE',
};

const EmployeesPage = () => {
  const [rows, setRows] = useState([]);
  const [sites, setSites] = useState([]);
  const [crews, setCrews] = useState([]);
  const [open, setOpen] = useState(false);
  const [form, setForm] = useState(emptyForm);
  const canEdit = ['ADMIN', 'HR'].includes(getRole());

  const load = () => {
    hrApi.employees().then(setRows).catch(err => notifyError(err.message));
  };

  useEffect(() => {
    load();
    hrApi.sites().then(setSites);
    hrApi.crews().then(setCrews);
  }, []);

  const handleSave = async () => {
    try {
      const payload = {
        ...form,
        home_site_id: form.home_site_id ? Number(form.home_site_id) : null,
      };
      await hrApi.createEmployee(payload);
      notifySuccess('Employee created');
      setOpen(false);
      setForm(emptyForm);
      load();
    } catch (err) {
      notifyError(err.message);
    }
  };

  const assignCrew = async (employeeId, crewId) => {
    try {
      await hrApi.assignCrew(employeeId, { crew_id: Number(crewId) });
      notifySuccess('Crew assigned');
      load();
    } catch (err) {
      notifyError(err.message);
    }
  };

  return (
    <Box>
      <Typography variant="h4" mb={2}>
        Employees
      </Typography>
      {canEdit && (
        <Button variant="contained" sx={{ mb: 2 }} onClick={() => setOpen(true)}>
          Add employee
        </Button>
      )}
      <Table size="small">
        <TableHead>
          <TableRow>
            <TableCell>No</TableCell>
            <TableCell>Name</TableCell>
            <TableCell>Site</TableCell>
            <TableCell>Transport</TableCell>
            <TableCell>Status</TableCell>
            {canEdit && <TableCell>Assign crew</TableCell>}
          </TableRow>
        </TableHead>
        <TableBody>
          {rows.map(e => (
            <TableRow key={e.id}>
              <TableCell>{e.employee_no}</TableCell>
              <TableCell>
                {e.first_name} {e.last_name}
              </TableCell>
              <TableCell>{e.home_site?.name || '—'}</TableCell>
              <TableCell>{e.transport_mode}</TableCell>
              <TableCell>{e.status}</TableCell>
              {canEdit && (
                <TableCell>
                  <TextField
                    select
                    size="small"
                    label="Crew"
                    defaultValue=""
                    onChange={ev => ev.target.value && assignCrew(e.id, ev.target.value)}
                    sx={{ minWidth: 160 }}
                  >
                    <MenuItem value="">Select…</MenuItem>
                    {crews
                      .filter(c => !e.home_site_id || c.site_id === e.home_site_id)
                      .map(c => (
                        <MenuItem key={c.id} value={c.id}>
                          {c.name}
                        </MenuItem>
                      ))}
                  </TextField>
                </TableCell>
              )}
            </TableRow>
          ))}
        </TableBody>
      </Table>

      <Dialog open={open} onClose={() => setOpen(false)} fullWidth maxWidth="sm">
        <DialogTitle>Add employee</DialogTitle>
        <DialogContent>
          <TextField fullWidth margin="dense" label="Employee number" value={form.employee_no} onChange={e => setForm({ ...form, employee_no: e.target.value })} />
          <TextField fullWidth margin="dense" label="First name" value={form.first_name} onChange={e => setForm({ ...form, first_name: e.target.value })} />
          <TextField fullWidth margin="dense" label="Last name" value={form.last_name} onChange={e => setForm({ ...form, last_name: e.target.value })} />
          <TextField fullWidth margin="dense" label="Phone" value={form.phone} onChange={e => setForm({ ...form, phone: e.target.value })} />
          <TextField select fullWidth margin="dense" label="Home site" value={form.home_site_id} onChange={e => setForm({ ...form, home_site_id: e.target.value })}>
            {sites.map(s => (
              <MenuItem key={s.id} value={String(s.id)}>
                {s.name}
              </MenuItem>
            ))}
          </TextField>
          <TextField select fullWidth margin="dense" label="Transport" value={form.transport_mode} onChange={e => setForm({ ...form, transport_mode: e.target.value })}>
            {['NONE', 'PICKUP', 'DROPOFF', 'BOTH'].map(m => (
              <MenuItem key={m} value={m}>
                {m}
              </MenuItem>
            ))}
          </TextField>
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

export default EmployeesPage;