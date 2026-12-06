import test from 'node:test'
import assert from 'node:assert/strict'
import { getTotLessonMediaState } from '../src/utils/totLessonMedia.js'
import { resolveTotLessonGradeId, totGradeRoute, totLessonRoute } from '../src/utils/totLessonNavigation.js'

test('lesson navigation requires the route grade to match the lesson parent', () => {
  const lesson = { grade: { id: 12 } }

  assert.equal(resolveTotLessonGradeId('12', lesson), '12')
  assert.equal(resolveTotLessonGradeId('13', lesson), null)
  assert.equal(resolveTotLessonGradeId('12', { grade: null }), null)
})

test('lesson navigation URLs use the authoritative grade and lesson identifiers', () => {
  assert.equal(totGradeRoute(12), '/tot/grade/12')
  assert.equal(totLessonRoute(12, 4), '/tot/grade/12/lesson/4')
})

test('uploaded lesson media falls back when the URL is missing or the video fails', () => {
  assert.deepEqual(getTotLessonMediaState({ mediaType: 'video_upload', videoUrl: '/media/lesson.mp4' }), {
    type: 'video',
    url: '/media/lesson.mp4',
  })
  assert.deepEqual(getTotLessonMediaState({
    mediaType: 'video_upload',
    videoUrl: '/media/lesson.mp4',
    videoFailed: true,
  }), { type: 'unavailable' })
  assert.deepEqual(getTotLessonMediaState({ mediaType: 'video_upload', videoUrl: null }), { type: 'unavailable' })
})

test('YouTube lesson media is normalized before it can be embedded', () => {
  assert.deepEqual(getTotLessonMediaState({
    mediaType: 'youtube',
    youtubeEmbedUrl: 'https://www.youtube.com/watch?v=abcd1234',
  }), { type: 'youtube', url: 'https://www.youtube.com/embed/abcd1234' })
  assert.deepEqual(getTotLessonMediaState({
    mediaType: 'youtube',
    youtubeEmbedUrl: 'https://evil.example/embed/abcd1234',
  }), { type: 'unavailable' })
})
