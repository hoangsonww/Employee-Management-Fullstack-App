import React, { useEffect, useState } from 'react';
import { Box, Card, CardContent, Grid, Typography } from '@mui/material';
import { hrApi } from '../../services/hrApi';
import { notifyError } from '../../utils/toast';

const ShiftsPage = () => {
  const [shifts, setShifts] = useState([]);
  const [patterns, setPatterns] = useState([]);
  const [crews, setCrews] = useState([]);

  useEffect(() => {
    Promise.all([hrApi.shiftTypes(), hrApi.rotationPatterns(), hrApi.crews()])
      .then(([s, p, c]) => {
        setShifts(s);
        setPatterns(p);
        setCrews(c);
      })
      .catch(err => notifyError(err.message));
  }, []);

  return (
    <Box>
      <Typography variant="h4" mb={2}>
        Shifts & crews
      </Typography>
      <Grid container spacing={2}>
        <Grid item xs={12} md={4}>
          <Card>
            <CardContent>
              <Typography variant="h6">Shift types</Typography>
              {shifts.map(st => (
                <Typography key={st.id} variant="body2">
                  {st.name} ({st.start_time?.slice(0, 5)} – {st.end_time?.slice(0, 5)})
                  {st.crosses_midnight ? ' · crosses midnight' : ''}
                </Typography>
              ))}
            </CardContent>
          </Card>
        </Grid>
        <Grid item xs={12} md={4}>
          <Card>
            <CardContent>
              <Typography variant="h6">Rotation patterns</Typography>
              {patterns.map(p => (
                <Typography key={p.id} variant="body2">
                  {p.name} ({p.cycle_length_days} days)
                </Typography>
              ))}
            </CardContent>
          </Card>
        </Grid>
        <Grid item xs={12} md={4}>
          <Card>
            <CardContent>
              <Typography variant="h6">Crews</Typography>
              {crews.map(c => (
                <Typography key={c.id} variant="body2">
                  {c.site?.name}: {c.name} (anchor {c.anchor_date})
                </Typography>
              ))}
            </CardContent>
          </Card>
        </Grid>
      </Grid>
    </Box>
  );
};

export default ShiftsPage;