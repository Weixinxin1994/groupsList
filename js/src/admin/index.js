import app from 'flarum/admin/app';

app.initializers.add('custom/discussions-item', () => {
  // 注册扩展设置
  app.extensionData
    .for('custom-groups-list')
});
