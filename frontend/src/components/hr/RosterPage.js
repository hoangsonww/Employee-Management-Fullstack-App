import React, { useEffect, useState } from 'react';
import { Box, MenuItem, Table, TableBody, TableCell, TableHead, TableRow, TextField, Typography } from '@mui/material';
import { hrApi } from '../../services/hrApi';
import { getRole } from '../../services/authService';
import { notifyError } from '../../utils/toast';

const RosterPage = () => {
  const today = new Date().toISOString().slice(0, 10);
  const future = new Date();
  future.setDate(future.getDate() + 14);
  const [from, setFrom] = useState(today);
  const [to, setTo] = useState(future.toISOString().slice(0, 10));
  const [siteId, setSiteId] = useState('');
  const [sites, setSites] = useState([]);
  const [rows, setRows] = useState([]);
  const canPickSite = ['ADMIN', 'HR', 'MANAGER'].includes(getRole());

  useEffect(() => {
    hrApi.sites().then(setSites);
  }, []);

  useEffect(() => {
    hrApi
      .roster(from, to, siteId || undefined)
      .then(r => setRows(r.rows || []))
      .catch(err => notifyError(err.message));
  }, [from, to, siteId]);

  const dates = [...new Set(rows.map(r => r.date))].sort();
  const employees = [...new Map(rows.map(r => [r.employee_id, r])).values()];

  return (
    <Box>
      <Typography variant="h4" mb={2}>
        Roster
      </Typography>
      <Box display="flex" gap={2} mb={2} flexWrap="wrap">
        <TextField type="date" size="small" label="From" InputLabelProps={{ shrink: true }} value={from} onChange={e => setFrom(e.target.value)} />
        <TextField type="date" size="small" label="To" InputLabelProps={{ shrink: true }} value={to} onChange={e => setTo(e.target.value)} />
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
      </Box>
      <Table size="small" sx={{ overflowX: 'auto', display: 'block' }}>
        <TableHead>
          <TableRow>
            <TableCell>Employee</TableCell>
            {dates.map(d => (
              <TableCell key={d}>{d.slice(5)}</TableCell>
            ))}
          </TableRow>
        </TableHead>
        <TableBody>
          {employees.map(emp => {
            const map = rows.filter(r => r.employee_id === emp.employee_id);
            return (
              <TableRow key={emp.employee_id}>
                <TableCell>{emp.employee_name}</TableCell>
                {dates.map(d => {
                  const cell = map.find(r => r.date === d);
                  return <TableCell key={d}>{cell?.shift_short || ''}</TableCell>;
                })}
              </TableRow>
            );
          })}
        </TableBody>
      </Table>
    </Box>
  );
};

export default RosterPage;