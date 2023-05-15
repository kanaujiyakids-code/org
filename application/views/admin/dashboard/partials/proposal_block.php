
                <div class="panel_s">
                    <div class="panel-body" style="height: 350px;">
                        <p style="font-size: 18px; margin-bottom: 10px;">Proposals</p>

                        <div style="font-size: 12px; margin-bottom: 10px;">Recent Activity (Past 7 Days)</div>

                        <!-- HEADER -->
                        <div style="background: #e9ecef; padding: 4px; border-radius: 6px; font-size: 13px; display: flex; justify-content: space-between; text-align: center; margin-bottom: 6px;">
                            <div style="flex:1;">Status</div>
                            <div style="flex:1;">Proposals</div>
                            <div style="flex:1;">Value</div>
                        </div>

                        <!-- Recent Open -->
                        <div style="background: #f8f9fa; border-radius: 6px; margin-bottom: 8px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; text-align: center;">
                                <div style="flex: 1;">
                                    <span class="badge bg-secondary">Open</span>
                                </div>
                                <div style="width: 1px; background: #ccc; height: 20px;"></div>
                                <div style="flex: 1;"><strong><?= $proposals['recent_open_count'] == 0 ? $proposals['recent_open_count']: "<a href='".admin_url('proposals?days=b7&status=1&staffid='.$current_user->staffid.'')."' target='_blank'>".$proposals['recent_open_count']."</a>" ?></strong></div>
                                <div style="width: 1px; background: #ccc; height: 20px;"></div>
                                <div style="flex: 1;"><strong><?= number_format($proposals['recent_open_total'], 0); ?></strong></div>
                            </div>
                        </div>

                        <!-- Recent Sent -->
                        <div style="background: #f8f9fa; border-radius: 6px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; text-align: center;">
                                <div style="flex: 1;">
                                    <span class="badge bg-info">Sent</span>
                                </div>
                                <div style="width: 1px; background: #ccc; height: 20px;"></div>
                                <div style="flex: 1;"><strong><?= $proposals['recent_sent_count'] == 0 ? $proposals['recent_sent_count']: "<a href='".admin_url('proposals?days=b7&status=4&staffid='.$current_user->staffid.'')."' target='_blank'>".$proposals['recent_sent_count']."</a>" ?></strong></div>
                                <div style="width: 1px; background: #ccc; height: 20px;"></div>
                                <div style="flex: 1;"><strong><?= number_format($proposals['recent_sent_total'], 0); ?></strong></div>
                            </div>
                        </div>

                        <hr style="margin: 10px 0;">

                        <div style="font-size: 12px; margin-bottom: 10px;">More than 7 Days Ago</div>

                        <!-- HEADER -->
                        <div style="background: #e9ecef; padding: 4px; border-radius: 6px; font-size: 13px; display: flex; justify-content: space-between; text-align: center; margin-bottom: 6px;">
                            <div style="flex:1;">Status</div>
                            <div style="flex:1;">Proposals</div>
                            <div style="flex:1;">Value</div>
                        </div>

                        <!-- Older Open -->
                        <div style="background: #f8f9fa; padding: 4px; border-radius: 6px; margin-bottom: 8px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; text-align: center;">
                                <div style="flex: 1;">
                                    <span class="badge bg-secondary">Open</span>
                                </div>
                                <div style="width: 1px; background: #ccc; height: 20px;"></div>
                                <div style="flex: 1;"><strong><?= $proposals['older_open_count'] == 0 ? $proposals['older_open_count']: "<a href='".admin_url('proposals?days=a7&status=1&staffid='.$current_user->staffid.'')."' target='_blank'>".$proposals['older_open_count']."</a>" ?></strong></div>
                                <div style="width: 1px; background: #ccc; height: 20px;"></div>
                                <div style="flex: 1;"><strong><?= number_format($proposals['older_open_total'], 0); ?></strong></div>
                            </div>
                        </div>

                        <!-- Older Sent -->
                        <div style="background: #f8f9fa; padding: 4px; border-radius: 6px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; text-align: center;">
                                <div style="flex: 1;">
                                    <span class="badge bg-info">Sent</span>
                                </div>
                                <div style="width: 1px; background: #ccc; height: 20px;"></div>
                                <div style="flex: 1;"><strong><?= $proposals['older_sent_count'] == 0 ? $proposals['older_sent_count']: "<a href='".admin_url('proposals?days=a7&status=4&staffid='.$current_user->staffid.'')."' target='_blank'>".$proposals['older_sent_count']."</a>" ?></strong></div>
                                <div style="width: 1px; background: #ccc; height: 20px;"></div>
                                <div style="flex: 1;"><strong><?= number_format($proposals['older_sent_total'], 0); ?></strong></div>
                            </div>
                        </div>

                    </div>
                </div>