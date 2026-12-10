import { publicContentRequest, validateCollection, validateDetail } from './publicContentApi.js'

async function collection(path, signal) {
  return validateCollection(await publicContentRequest(path, signal))
}

async function detail(path, signal) {
  return validateDetail(await publicContentRequest(path, signal))
}

export const getGalleryAlbums = (signal) => collection('/media/albums', signal)
export const getGalleryAlbum = (id, signal) => detail(`/media/albums/${encodeURIComponent(id)}`, signal)
export const getMagazineIssues = (signal) => collection('/media/magazines', signal)
export const getSongClasses = (signal) => collection('/media/song-grades', signal)
export const getGradeSongs = (classId, signal) => collection(`/media/song-grades/${encodeURIComponent(classId)}/songs`, signal)
export const getDhammaSongs = (signal) => collection('/media/dhamma-songs', signal)

export function localized(value, language) {
  if (typeof value === 'string') return value
  return value?.[language] || value?.en || ''
}
